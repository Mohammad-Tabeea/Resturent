<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\Offer;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            [
                'title' => 'Family Offer',
                'description' => 'Perfect meal for the whole family.',
                'discount_percentage' => 50,
            ],
            [
                'title' => 'Weekend Deal',
                'description' => 'Enjoy your weekend with tasty food.',
                'discount_percentage' => 30,
            ],
            [
                'title' => 'Burger Lovers',
                'description' => 'Special discount for burger fans.',
                'discount_percentage' => 40,
            ],
        ];

        foreach ($offers as $data) {

            $offer = Offer::create([
                'title' => $data['title'],
                'description' => $data['description'],
                'discount_percentage' => $data['discount_percentage'],
                'is_active' => true,
                'image' => null,
            ]);

            // اختيار 4 أطعمة عشوائياً وربطها بالعرض
            $foods = Food::inRandomOrder()
                ->take(4)
                ->pluck('id');

            $offer->foods()->attach($foods);
        }
    }
}