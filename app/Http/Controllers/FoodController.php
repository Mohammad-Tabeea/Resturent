<?php

namespace App\Http\Controllers;

use App\DTOs\FoodDTO;
use App\Http\Requests\StoreFoodRequest;
use App\Http\Requests\UpdateFoodRequest;
use App\Models\Food;
use App\Services\FoodService;

class FoodController extends Controller
{
    public function __construct(
        private readonly FoodService $service
    ) {
    }

    public function index()
    {
        $foods = $this->service->getAll();
    }

    public function store(StoreFoodRequest $request)
    {
        $dto = FoodDTO::fromArray($request->validated());

        $food = $this->service->create($dto);

        return redirect()
            ->with('success', 'Food created successfully.');
    }


    public function update(UpdateFoodRequest $request, Food $food)
    {
        $dto = FoodDTO::fromArray($request->validated());

        $food = $this->service->update($food, $dto);

        return redirect()
            ->with('success', 'Food updated successfully.');
    }

    public function destroy(Food $food)
    {
        $this->service->delete($food);

        return redirect()
            ->with('success', 'Food deleted successfully.');
    }

    public function getFeaturedFoods()
    {
        $foodsFeatured = $this->service->getFeaturedFoods();

        return view(
            'home',
            compact('foodsFeatured')
        );
    }

    public function getAvailableFoods()
    {
        $foodsAvailable = $this->service->getAvailableFoods();

        return view(
            'home',
            compact('foodsAvailable')
        );
    }

    public function getByCategorySlug(string $categorySlug)
    {
        $getByCategory = $this->service->getByCategorySlug($categorySlug);

        return view(
            'menu.category',
            compact('getByCategory')
        );
    }

    public function show(Food $food)
    {
        $food->load(['sizes', 'activeOffer']);

        return view('food.show', compact('food'));
    }
}
