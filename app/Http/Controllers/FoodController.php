<?php

namespace App\Http\Controllers;

use App\DTOs\FoodDTO;
use App\Http\Requests\StoreFoodRequest;
use App\Http\Requests\UpdateFoodRequest;
use App\Models\Food;
use App\Services\FoodService;
use App\Support\StorefrontCache;

class FoodController extends Controller
{
    public function __construct(private readonly FoodService $service) {}

    public function index()
    {
        $foods = $this->service->getAll();
        return view('admin.foods.index', compact('foods'));
    }

    public function store(StoreFoodRequest $request)
    {
        $this->service->create(FoodDTO::fromArray($request->validated()));
        StorefrontCache::invalidate();
        return back()->with('success', 'Food created successfully.');
    }

    public function update(UpdateFoodRequest $request, Food $food)
    {
        $this->service->update($food, FoodDTO::fromArray($request->validated()));
        StorefrontCache::invalidate();
        return back()->with('success', 'Food updated successfully.');
    }

    public function destroy(Food $food)
    {
        $this->service->delete($food);
        StorefrontCache::invalidate();
        return back()->with('success', 'Food deleted successfully.');
    }

    public function getFeaturedFoods()
    {
        $foodsFeatured = $this->service->getFeaturedFoods();
        return view('home', compact('foodsFeatured'));
    }

    public function getAvailableFoods()
    {
        $foodsAvailable = $this->service->getAvailableFoods();
        return view('home', compact('foodsAvailable'));
    }

    public function getByCategorySlug(string $categorySlug)
    {
        $getByCategory = $this->service->getByCategorySlug($categorySlug);
        return view('menu.category', compact('getByCategory'));
    }

    public function show(Food $food)
    {
        $food->load(['sizes', 'activeOffers']);
        return view('food.show', compact('food'));
    }
}
