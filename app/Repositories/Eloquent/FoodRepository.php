<?php

namespace App\Repositories\Eloquent;

use App\DTOs\FoodDTO;
use App\Models\Food;
use App\Repositories\Interfaces\FoodRepositoryInterface;

class FoodRepository implements FoodRepositoryInterface
{
    public function getAll()
    {
        return Food::with(['category', 'images', 'sizes'])
            ->latest()
            ->paginate();
    }

    public function find(int $id): Food
    {
        return Food::with(['category', 'images', 'sizes'])
            ->findOrFail($id);
    }

    public function create(FoodDTO $dto): Food
    {
        return Food::create([
            'category_id' => $dto->category_id,
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'image' => $dto->image,
            'calories' => $dto->calories,
            'preparation_time' => $dto->preparation_time,
            'is_featured' => $dto->is_featured,
            'is_available' => $dto->is_available,
        ]);
    }

    public function update(Food $food, FoodDTO $dto): Food
    {
        $food->update([
            'category_id' => $dto->category_id,
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'image' => $dto->image,
            'calories' => $dto->calories,
            'preparation_time' => $dto->preparation_time,
            'is_featured' => $dto->is_featured,
            'is_available' => $dto->is_available,
        ]);

        return $food->fresh();
    }

    public function getAvailableFoods()
    {
        return Food::with('category')
            ->where('is_available', true)
            ->get()
            ->groupBy('category_id')
            ->flatMap(function ($foods) {
                return $foods->take(5);
            })
            ->values();
    }

    public function getFeaturedFoods()
    {
        return Food::with('category')
            ->where('is_featured', true)->take(5)
            ->get();
    }

    public function delete(Food $food): bool
    {
        return $food->delete();
    }

    public function getByCategorySlug(string $slug)
    {
        return Food::with(['category', 'activeOffer'])
            ->whereHas('category', function ($q) use ($slug) {
                $q->where('slug', $slug);
            })
            ->where('is_available', true)
            ->latest()
            ->paginate(12);
    }

    public function getPaginatedFoods()
    {
        return Food::with(['category', 'activeOffer'])
            ->where('is_available', true)
            ->latest()
            ->paginate(12);
    }
}
