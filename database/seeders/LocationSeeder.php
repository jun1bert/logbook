<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'eLab 1',
                'slug' => 'elab-1',
                'description' => 'Electronic Laboratory 1',
                'allow_computer_usage' => true,
                'allow_uconnect' => true,
                'is_active' => true,
            ],
            [
                'name' => 'eLab 2',
                'slug' => 'elab-2',
                'description' => 'Electronic Laboratory 2',
                'allow_computer_usage' => true,
                'allow_uconnect' => true,
                'is_active' => true,
            ],
            [
                'name' => 'MIS',
                'slug' => 'mis',
                'description' => 'Management Information Systems',
                'allow_computer_usage' => false,
                'allow_uconnect' => true,
                'is_active' => true,
            ],
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate(
                ['slug' => $location['slug']],
                $location
            );
        }
    }
}