<?php

namespace App\Repositories\Interfaces;

use App\DTOs\FoodDTO;
use App\Models\Food;

interface FoodRepositoryInterface
{
    public function getAll();

    public function find(int $id): Food;

    public function create(FoodDTO $dto): Food;

    public function update(Food $food, FoodDTO $dto): Food;

    public function delete(Food $food): bool;

    public function getAvailableFoods();

    public function getFeaturedFoods();

    public function getByCategorySlug(string $slug);

    public function getPaginatedFoods();
}
