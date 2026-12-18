<?php

namespace Tests\Feature;

use App\Models\ConcernCategory;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KioskVisitTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_student_can_confirm_one_computer_visit(): void
    {
        $location = $this->location();
        $this->withoutVite()->get(route('kiosk.index', $location->slug))
            ->assertOk()
            ->assertSee('Computer use')
            ->assertSee(route('kiosk.visits.store', $location->slug));
        $token = $this->verifyStudent($location);
        $this->assertDatabaseEmpty('visit_concerns');

        $url = route('kiosk.visits.store', $location->slug);
        $payload = ['visit_token' => $token, 'purpose' => 'computer', 'id_number' => 'unverified'];
        $this->postJson($url, $payload)->assertCreated();
        $this->postJson($url, $payload)->assertConflict();

        $this->assertDatabaseCount('visit_concerns', 1);
        $this->assertDatabaseHas('visit_concerns', [
            'id_number' => '00123',
            'location_id' => $location->id,
            'concern_category_id' => null,
            'details' => null,
        ]);
    }

    public function test_uconnect_visit_requires_details_for_the_selected_concern(): void
    {
        $location = $this->location();
        $concern = ConcernCategory::create([
            'name' => 'Other concern',
            'slug' => 'other',
            'requires_details' => true,
            'is_active' => true,
        ]);
        $token = $this->verifyStudent($location);
        $url = route('kiosk.visits.store', $location->slug);
        $payload = [
            'visit_token' => $token,
            'purpose' => 'uconnect',
            'concern_category_id' => $concern->id,
        ];

        $this->postJson($url, $payload)->assertUnprocessable()->assertJsonValidationErrors('details');
        $this->assertDatabaseEmpty('visit_concerns');
        $this->postJson($url, [...$payload, 'details' => 'Account displays an incorrect name.'])->assertCreated();

        $this->assertDatabaseHas('visit_concerns', [
            'id_number' => '00123',
            'concern_category_id' => $concern->id,
            'details' => 'Account displays an incorrect name.',
        ]);
    }

    public function test_kiosk_rejects_a_disabled_purpose_without_consuming_verification(): void
    {
        $location = $this->location(allowsComputers: false);
        $token = $this->verifyStudent($location);

        $this->postJson(route('kiosk.visits.store', $location->slug), [
            'visit_token' => $token,
            'purpose' => 'computer',
        ])->assertUnprocessable()->assertJsonValidationErrors('purpose')->assertSessionHas('verified_student');

        $this->assertDatabaseEmpty('visit_concerns');
    }

    public function test_expired_verification_cannot_record_a_visit(): void
    {
        $location = $this->location();
        $token = $this->verifyStudent($location);
        $this->travel(10)->minutes();

        $this->postJson(route('kiosk.visits.store', $location->slug), [
            'visit_token' => $token,
            'purpose' => 'computer',
        ])->assertConflict();

        $this->assertDatabaseEmpty('visit_concerns');
    }

    public function test_unknown_student_number_shows_the_valid_id_prompt(): void
    {
        config(['services.sias.url' => 'https://sias.test/sias', 'services.sias.key' => 'test-key']);
        Http::preventStrayRequests()->fake([
            'https://sias.test/sias/student?api_key=test-key&id_number=00123' => Http::response(['message' => 'Student not found.'], 404),
        ]);

        $this->postJson(route('kiosk.student.lookup'), ['id_number' => '00123'])
            ->assertNotFound()
            ->assertJsonPath('message', 'Please enter a valid student ID number.');
    }

    public function test_unavailable_sias_shows_a_service_error(): void
    {
        config(['services.sias.url' => 'https://sias.test/sias', 'services.sias.key' => 'test-key']);
        Http::preventStrayRequests()->fake([
            'https://sias.test/sias/student?api_key=test-key&id_number=00123' => Http::response([], 503),
        ]);

        $this->postJson(route('kiosk.student.lookup'), ['id_number' => '00123'])
            ->assertServiceUnavailable()
            ->assertJsonPath('message', 'Unable to connect to SIAS. Please try again.');
    }

    private function location(bool $allowsComputers = true): Location
    {
        return Location::create([
            'name' => 'Main Lab',
            'slug' => 'main-lab',
            'allow_computer_usage' => $allowsComputers,
            'allow_uconnect' => true,
            'is_active' => true,
        ]);
    }

    private function verifyStudent(Location $location): string
    {
        config(['services.sias.url' => 'https://sias.test/sias', 'services.sias.key' => 'test-key']);
        Http::preventStrayRequests()->fake([
            'https://sias.test/sias/student?api_key=test-key&id_number=00123' => Http::response([[
                'id' => 42,
                'code' => '00123',
                'name' => 'Test Student',
                'college' => 'Test College',
                'course' => 'Test Course',
            ]]),
        ]);

        return $this->postJson(route('kiosk.student.lookup'), [
            'id_number' => '00123',
            'location_slug' => $location->slug,
        ])->assertOk()->json('visit_token');
    }
}
