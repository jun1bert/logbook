<?php

namespace Database\Seeders;

use App\Models\ConcernCategory;
use Illuminate\Database\Seeder;

class ConcernCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            [
                'name' => 'Forgot Password',
                'slug' => 'forgot-password',
                'description' => 'Assistance with forgotten UConnect passwords.',
                'requires_details' => false,
                'sort_order' => 10,
                'is_active' => true,
            ],

            [
                'name' => 'Account Activation',
                'slug' => 'account-activation',
                'description' => 'Assistance with activating a UConnect account.',
                'requires_details' => false,
                'sort_order' => 20,
                'is_active' => true,
            ],

            [
                'name' => 'Unable to Login',
                'slug' => 'unable-to-login',
                'description' => 'Assistance with UConnect login problems.',
                'requires_details' => false,
                'sort_order' => 30,
                'is_active' => true,
            ],

            [
                'name' => 'Locked Account',
                'slug' => 'locked-account',
                'description' => 'Assistance with locked UConnect accounts.',
                'requires_details' => false,
                'sort_order' => 40,
                'is_active' => true,
            ],

            [
                'name' => 'Account Information Update',
                'slug' => 'account-information-update',
                'description' => 'Assistance with updating account information.',
                'requires_details' => false,
                'sort_order' => 50,
                'is_active' => true,
            ],

            [
                'name' => 'Others',
                'slug' => 'others',
                'description' => 'Other UConnect concerns not listed above.',
                'requires_details' => true,
                'sort_order' => 60,
                'is_active' => true,
            ],

        ];

        foreach ($categories as $category) {

            ConcernCategory::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );

        }
    }
}
