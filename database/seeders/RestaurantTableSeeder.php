<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RestaurantTable;

class RestaurantTableSeeder extends Seeder
{
    public function run(): void
    {
        RestaurantTable::insert([
            [
                'name' => 'Table 1',
                'capacity' => 2,
                'status' => 'available',
            ],
            [
                'name' => 'Table 2',
                'capacity' => 2,
                'status' => 'available',
            ],
            [
                'name' => 'Table 3',
                'capacity' => 4,
                'status' => 'available',
            ],
            [
                'name' => 'Table 4',
                'capacity' => 4,
                'status' => 'available',
            ],
            [
                'name' => 'Table 5',
                'capacity' => 6,
                'status' => 'available',
            ],
            [
                'name' => 'Table 6',
                'capacity' => 8,
                'status' => 'available',
            ],
            [
                'name' => 'Table 7',
                'capacity' => 4,
                'status' => 'available',
            ],
            [
                'name' => 'Table 8',
                'capacity' => 4,
                'status' => 'available',
            ],
            [
                'name' => 'Table 9',
                'capacity' => 6,
                'status' => 'available',
            ],
            [
                'name' => 'Table 10',
                'capacity' => 8,
                'status' => 'available',
            ],
        ]);
    }
}