<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\FoodService;

class MenuController extends Controller
{
    public function __construct(
        private readonly FoodService $foodService
    ) {}

    public function index()
    {
        $foods = $this->foodService->getPaginatedFoods();
        $categories = Category::all();

        return view('menu.index', compact('foods', 'categories'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $foods = $this->foodService->getByCategorySlug($slug);

        $categories = Category::all();

        return view('menu.category', compact('foods', 'categories', 'category'));
    }
}