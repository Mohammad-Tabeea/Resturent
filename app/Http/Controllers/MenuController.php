<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\FoodService;
use App\Support\StorefrontCache;
use Illuminate\Support\Facades\Cache;

class MenuController extends Controller
{
    public function __construct(private readonly FoodService $foodService) {}

    public function index()
    {
        $version = StorefrontCache::version();
        $page = max(1, (int) request()->query('page', 1));
        $foods = Cache::remember("storefront:menu:v{$version}:page:{$page}", now()->addMinutes(5),
            fn () => $this->foodService->getPaginatedFoods());
        $categories = Cache::remember("storefront:categories:v{$version}", now()->addMinutes(10),
            fn () => Category::query()->orderBy('name')->get());

        return view('menu.index', compact('foods', 'categories'));
    }

    public function category(string $slug)
    {
        $version = StorefrontCache::version();
        $category = Cache::remember("storefront:category:v{$version}:{$slug}", now()->addMinutes(10),
            fn () => Category::where('slug', $slug)->firstOrFail());
        $page = max(1, (int) request()->query('page', 1));
        $foods = Cache::remember("storefront:category-foods:v{$version}:{$slug}:page:{$page}", now()->addMinutes(5),
            fn () => $this->foodService->getByCategorySlug($slug));
        $categories = Cache::remember("storefront:categories:v{$version}", now()->addMinutes(10),
            fn () => Category::query()->orderBy('name')->get());

        return view('menu.category', compact('foods', 'categories', 'category'));
    }
}
