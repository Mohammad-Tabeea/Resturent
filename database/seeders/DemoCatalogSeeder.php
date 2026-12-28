<?php

namespace Database\\Seeders;

use App\\Models\\Category;
use App\\Models\\Food;
use App\\Models\\FoodSize;
use Illuminate\\Database\\Seeder;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Burgers' => [
                [
                    'name' => 'Classic Burger',
                    'description' => 'Beef patty, lettuce, tomato and house sauce.',
                    'price' => 45000,
                    'sizes' => ['Regular' => 45000, 'Double' => 65000],
                ],
                [
                    'name' => 'Crispy Chicken Burger',
                    'description' => 'Crispy chicken, lettuce and creamy sauce.',
                    'price' => 40000,
                    'sizes' => ['Regular' => 40000, 'Large' => 55000],
                ],
            ],
            'Pizza' => [
                [
                    'name' => 'Margherita Pizza',
                    'description' => 'Tomato sauce, mozzarella and fresh basil.',
                    'price' => 60000,
                    'sizes' => ['Medium' => 60000, 'Large' => 85000],
                ],
                [
                    'name' => 'Pepperoni Pizza',
                    'description' => 'Tomato sauce, mozzarella and pepperoni.',
                    'price' => 75000,
                    'sizes' => ['Medium' => 75000, 'Large' => 100000],
                ],
            ],
            'Drinks' => [
                [
                    'name' => 'Fresh Orange Juice',
                    'description' => 'Freshly squeezed orange juice.',
                    'price' => 18000,
                    'sizes' => ['Regular' => 18000, 'Large' => 25000],
                ],
                [
                    'name' => 'Soft Drink',
                    'description' => 'Chilled soft drink.',
                    'price' => 10000,
                    'sizes' => ['Regular' => 10000],
                ],
            ],
        ];

        foreach ($catalog as $categoryName => $items) {
            $category = Category::updateOrCreate(
                ['name' => $categoryName],
                ['is_active' => true],
            );

            foreach ($items as $item) {
                $food = Food::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                    ],
                    [
                        'description' => $item['description'],
                        'price' => $item['price'],
                        'is_available' => true,
                        'is_featured' => false,
                    ],
                );

                foreach ($item['sizes'] as $sizeName => $price) {
                    FoodSize::updateOrCreate(
                        ['food_id' => $food->id, 'name' => $sizeName],
                        ['price' => $price],
                    );
                }
            }
        }
    }
}
