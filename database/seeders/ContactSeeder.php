<?php

namespace Database\Seeders;

use App\Models\ContactUS;
use Illuminate\Database\Seeder;


class ContactSeeder extends Seeder
{
    public function run(): void
    {
        ContactUS::create([
            'address' => 'Al-Midan, Damascus, Syria',
            'phone' => '+963912345678',
            'email' => 'info@restaurant.com',

            'start_working_hours' => '10:00:00',
            'end_working_hours' => '23:00:00',

            'google_map' =>
                'https://www.google.com/maps?q=Al-Midan,Damascus,Syria&output=embed',
        ]);
    }
}