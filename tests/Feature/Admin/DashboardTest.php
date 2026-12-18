<?php

namespace Tests\Feature\Admin;

use App\Models\ConcernCategory;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_configured_locations_without_placeholder_statistics(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        Location::create([
            'name' => 'Main Library',
            'slug' => 'main-library',
            'allow_computer_usage' => true,
            'allow_uconnect' => false,
            'is_active' => true,
        ]);
        $this->withoutVite();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeTextInOrder(['Visit Logs', 'No visits found for this selection.'])
            ->assertSeeTextInOrder(['Location Overview', 'Main Library', 'Computer Usage', 'Enabled', 'UConnect Assistance', 'Disabled'])
            ->assertSeeText('No visits to chart for this selection.')
            ->assertDontSeeText('Total Visits Today')
            ->assertDontSeeText('Recent Logbook Entries')
            ->assertDontSeeText('Reports & Analytics');
    }

    #[TestWith(['super_admin', [], 3])]
    #[TestWith(['super_admin', ['visit_from' => '2026-12-01', 'visit_to' => '2026-12-01'], 1])]
    #[TestWith(['super_admin', ['visit_to' => '2026-11-30'], 1])]
    #[TestWith(['super_admin', ['visit_to' => '2026-12-02'], 2, true])]
    #[TestWith(['location_admin', [], 2])]
    public function test_dashboard_charts_visits_within_selected_dates_and_visible_locations(string $role, array $filters, int $totalVisits, bool $selectLibrary = false): void
    {
        $library = Location::create(['name' => 'Library', 'slug' => 'library', 'is_active' => true]);
        $lab = Location::create(['name' => 'Lab', 'slug' => 'lab', 'is_active' => true]);
        $admin = User::factory()->create([
            'role' => $role,
            'location_id' => $library->id,
            'is_active' => true,
        ]);
        $printing = ConcernCategory::create(['name' => 'Printing', 'slug' => 'printing']);
        DB::table('visit_concerns')->insert([
            ['location_id' => $library->id, 'concern_category_id' => $printing->id, 'visited_at' => '2026-12-01 10:00:00'],
            ['location_id' => $library->id, 'concern_category_id' => $printing->id, 'visited_at' => '2026-12-02 10:00:00'],
            ['location_id' => $lab->id, 'concern_category_id' => $printing->id, 'visited_at' => '2026-11-30 10:00:00'],
        ]);
        if ($role === 'location_admin') {
            $filters['location'] = $lab->id;
        }
        if ($selectLibrary) {
            $filters['location'] = $library->id;
        }
        $this->withoutVite();

        $response = $this->actingAs($admin)->get(route('admin.dashboard', $filters));

        $response->assertOk()
            ->assertSeeTextInOrder(['Visits by purpose', "$totalVisits total visits", 'UConnect concern types', "$totalVisits total visits", 'Printing'])
            ->assertViewHas('visitLogs', fn ($logs): bool => $logs->total() === $totalVisits)
            ->assertSee('conic-gradient(');

        if ($role === 'location_admin') {
            $this->assertSame(['Library', 'Library'], $response->viewData('visitLogs')->pluck('location')->all());
        }
    }

    public function test_dashboard_rejects_an_end_date_before_the_start_date(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard', [
            'visit_from' => '2026-12-02',
            'visit_to' => '2026-12-01',
        ]))->assertSessionHasErrors([
            'visit_to' => 'The end date field must be a date after or equal to start date.',
        ]);
    }

    public function test_dashboard_logs_paginate_newest_first_and_keep_the_date_filter(): void
    {
        $location = Location::create(['name' => 'Library', 'slug' => 'library', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        foreach (range(1, 11) as $hour) {
            DB::table('visit_concerns')->insert([
                'location_id' => $location->id,
                'id_number' => sprintf('STUDENT-%03d', $hour),
                'visited_at' => sprintf('2026-12-01 %02d:00:00', $hour),
            ]);
        }
        $this->withoutVite();
        $filters = ['visit_from' => '2026-12-01'];

        $this->actingAs($admin)->get(route('admin.dashboard', $filters))
            ->assertOk()
            ->assertSeeTextInOrder(['Visit Logs', 'STUDENT-011', 'STUDENT-002'])
            ->assertDontSeeText('STUDENT-001')
            ->assertSee('visit_from=2026-12-01&amp;visit_page=2#visit-logs-title', false);

        $this->actingAs($admin)->get(route('admin.dashboard', [...$filters, 'visit_page' => 2]))
            ->assertOk()
            ->assertSeeTextInOrder(['Visit Logs', 'STUDENT-001'])
            ->assertDontSeeText('STUDENT-011');
    }

    public function test_dashboard_splits_visit_purposes_and_breaks_down_uconnect_concerns(): void
    {
        $location = Location::create(['name' => 'Library', 'slug' => 'library', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $password = ConcernCategory::create(['name' => 'Forgot Password', 'slug' => 'forgot-password']);
        $activation = ConcernCategory::create(['name' => 'Account Activation', 'slug' => 'account-activation']);
        DB::table('visit_concerns')->insert([
            ['location_id' => $location->id, 'concern_category_id' => null, 'visited_at' => '2026-12-01 10:00:00'],
            ['location_id' => $location->id, 'concern_category_id' => $password->id, 'visited_at' => '2026-12-01 10:00:00'],
            ['location_id' => $location->id, 'concern_category_id' => $password->id, 'visited_at' => '2026-12-02 10:00:00'],
            ['location_id' => $location->id, 'concern_category_id' => $activation->id, 'visited_at' => '2026-12-01 10:00:00'],
        ]);
        $this->withoutVite();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSeeTextInOrder(['Visits by purpose', '4 total visits', 'eLab usage', '1', 'UConnect concerns', '3'])
            ->assertSeeTextInOrder(['UConnect concern types', '3 total visits', 'Forgot Password', '2', 'Account Activation', '1']);
        $this->assertSame(2, substr_count($response->getContent(), 'conic-gradient('));
    }
}
