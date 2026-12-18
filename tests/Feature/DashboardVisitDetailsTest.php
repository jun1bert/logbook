<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DashboardVisitDetailsTest extends TestCase
{
    use RefreshDatabase;

    private const BATCH_URL = 'https://sias.test/sias/students';

    private const SINGLE_URL = 'https://sias.test/sias/student?api_key=test-key&id_number=00123';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.sias.url' => 'https://sias.test/sias', 'services.sias.key' => 'test-key']);
        Http::preventStrayRequests();
    }

    public function test_admin_visit_details_fetched_with_the_saved_numeric_sias_id(): void
    {
        $visit = $this->visit(siasId: 42);
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        Http::fake([self::BATCH_URL => Http::response([$this->student()])]);

        $this->actingAs($admin)->getJson(route('admin.visits.show', $visit))
            ->assertOk()
            ->assertJsonPath('visit.id_number', '00123')
            ->assertJsonPath('visit.location', 'Library')
            ->assertJsonPath('visit.details', 'Test visit')
            ->assertJsonPath('student.name', 'Test Student')
            ->assertJsonPath('student.college', 'Test College')
            ->assertJsonPath('student.course', 'Test Course')
            ->assertJsonMissingPath('visit.sias_id');

        Http::assertSent(fn (Request $request): bool => $request->url() === self::BATCH_URL
            && $request->method() === 'POST'
            && $request->hasHeader('X-API-Key', 'test-key')
            && $request->data() === ['id' => [42]]);
    }

    public function test_legacy_visit_resolves_the_numeric_id_before_fetching_the_student_profile(): void
    {
        $visit = $this->visit();
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        Http::fake([
            self::SINGLE_URL => Http::response([['id' => 42, 'code' => '00123']]),
            self::BATCH_URL => Http::response([$this->student()]),
        ]);

        $this->actingAs($admin)->getJson(route('admin.visits.show', $visit))
            ->assertOk()
            ->assertJsonPath('student.name', 'Test Student');

        Http::assertSentCount(2);
    }

    public function test_location_admin_cannot_load_another_locations_visit(): void
    {
        $visit = $this->visit(siasId: 42);
        $location = Location::create(['name' => 'Lab', 'slug' => 'lab', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'location_admin', 'location_id' => $location->id, 'is_active' => true]);

        $this->actingAs($admin)->getJson(route('admin.visits.show', $visit))->assertNotFound();

        Http::assertNothingSent();
    }

    public function test_saved_visit_details_remain_visible_during_a_sias_outage(): void
    {
        $visit = $this->visit(siasId: 42);
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        Http::fake([self::BATCH_URL => Http::response([], 503)]);

        $this->actingAs($admin)->getJson(route('admin.visits.show', $visit))
            ->assertOk()
            ->assertJsonPath('visit.id_number', '00123')
            ->assertJsonPath('student', null)
            ->assertJsonPath('student_message', 'SIAS is currently unavailable. Please try again later.');
    }

    private function visit(?int $siasId = null): int
    {
        $location = Location::create(['name' => 'Library', 'slug' => 'library', 'is_active' => true]);

        return DB::table('visit_concerns')->insertGetId([
            'location_id' => $location->id,
            'id_number' => '00123',
            'sias_id' => $siasId,
            'details' => 'Test visit',
            'visited_at' => '2026-12-01 09:30:00',
        ]);
    }

    private function student(): array
    {
        return ['id' => 42, 'code' => '00123', 'name' => 'Test Student', 'college' => 'Test College', 'course' => 'Test Course'];
    }
}
