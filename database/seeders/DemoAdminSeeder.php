<?php

namespace Database\\Seeders;

use App\\Models\\User;
use Illuminate\\Database\\Seeder;

class DemoAdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@restaurant.test'],
            [
                'name' => 'Restaurant',
                'last_name' => 'Admin',
                // Local development credentials only. Change before deployment.
                'password' => 'password',
                'status' => 'active',
            ],
        );

        $admin->syncRoles(['admin']);
    }
}
