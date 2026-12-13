<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // FoodSystemSeeder::class,
            // ContactSeeder::class,
            // RoleSeeder::class,
            UserRoleSeeder::class,

        ]);
    }
}
