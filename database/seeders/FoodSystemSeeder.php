<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;


class FoodSystemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Categories (10)
        $categories = [
            'Burgers',
            'Pizza',
            'Drinks',
            'Desserts',
            'Pasta',
            'Seafood',
            'Salads',
            'Grills',
            'Breakfast',
            'Snacks',
        ];

        $categoryModels = [];

        foreach ($categories as $cat) {
            $categoryModels[] = Category::create([
                'name' => $cat,
                'image' => null,
                'slug' => Str::slug($cat), // ✅ مهم جداً

                'is_active' => true,
            ]);
        }

        // 2. Food names pool
        $foodNames = [
            'Classic Burger',
            'Cheese Burger',
            'Chicken Burger',
            'Double Burger',
            'Pepperoni Pizza',
            'Margherita Pizza',
            'Veggie Pizza',
            'BBQ Pizza',
            'Coca Cola',
            'Fresh Juice',
            'Chocolate Cake',
            'Ice Cream',
            'Spaghetti',
            'Pasta Alfredo',
            'Grilled Salmon',
            'Shrimp Plate',
            'Caesar Salad',
            'Greek Salad',
            'Grilled Chicken',
            'Beef Steak',
            'Breakfast Sandwich',
            'Pancakes',
            'French Fries',
            'Nachos',
        ];

        // 3. Create 40 Foods
        for ($i = 1; $i <= 40; $i++) {

            $category = $categoryModels[array_rand($categoryModels)];

            Food::create([
                'category_id' => $category->id,
                'name' => $foodNames[array_rand($foodNames)]." #$i",
                'description' => 'Delicious food item made with fresh ingredients.',
                'price' => rand(3, 25),
                'image' => null,
                'calories' => rand(200, 900),
                'preparation_time' => rand(5, 30),
                'is_featured' => rand(0, 1),
                'is_available' => true,
            ]);
        }
    }
}
