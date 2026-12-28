<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class RestaurantTableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['name' => 'Table 1', 'capacity' => 2],
            ['name' => 'Table 2', 'capacity' => 2],
            ['name' => 'Table 3', 'capacity' => 4],
            ['name' => 'Table 4', 'capacity' => 4],
            ['name' => 'Table 5', 'capacity' => 6],
            ['name' => 'Table 6', 'capacity' => 8],
            ['name' => 'Table 7', 'capacity' => 4],
            ['name' => 'Table 8', 'capacity' => 4],
            ['name' => 'Table 9', 'capacity' => 6],
            ['name' => 'Table 10', 'capacity' => 8],
        ];

        foreach ($tables as $table) {
            RestaurantTable::updateOrCreate(
                ['name' => $table['name']],
                ['capacity' => $table['capacity'], 'is_active' => true],
            );
        }
    }
}
