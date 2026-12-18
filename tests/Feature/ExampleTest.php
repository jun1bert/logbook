<?php

namespace Tests\Feature;

use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lists_active_kiosks_and_links_to_them(): void
    {
        $active = Location::create([
            'name' => 'Main Library',
            'slug' => 'main-library',
            'is_active' => true,
        ]);
        Location::create([
            'name' => 'Closed Computer Lab',
            'slug' => 'closed-computer-lab',
            'is_active' => false,
        ]);

        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSeeText('Select a kiosk')
            ->assertSeeText($active->name)
            ->assertSee('href="'.route('kiosk.index', ['slug' => $active->slug]).'"', false)
            ->assertDontSeeText('Closed Computer Lab');

        $this->get(route('kiosk.index', ['slug' => $active->slug]))
            ->assertOk()
            ->assertSeeText('Welcome, Student!')
            ->assertSeeText('Student ID Number')
            ->assertSeeText('Continue')
            ->assertSeeText('Back to kiosk selection')
            ->assertSee('id="student-id"', false);
    }

    public function test_home_shows_a_message_when_no_kiosks_are_available(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSeeText('No kiosks are currently available.');
    }
}
