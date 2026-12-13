<?php

namespace App\Services;

use App\DTOs\FoodDTO;
use App\Models\Food;
use App\Repositories\Interfaces\FoodRepositoryInterface;

class FoodService
{
    public function __construct(
        private readonly FoodRepositoryInterface $repository
    ) {
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getAvailableFoods()
    {
        return $this->repository->getAvailableFoods();

    }

    public function getFeaturedFoods()
    {
        return $this->repository->getFeaturedFoods();
    }

    public function find(int $id)
    {
        return $this->repository->find($id);
    }

    public function create(FoodDTO $dto)
    {
        return $this->repository->create($dto);
    }

    public function update(Food $food, FoodDTO $dto)
    {
        return $this->repository->update($food, $dto);
    }

    public function delete(Food $food)
    {
        return $this->repository->delete($food);
    }

    public function getByCategorySlug(string $categorySlug)
    {
        return $this->repository->getByCategorySlug($categorySlug);
    }

    public function getPaginatedFoods()
    {
        return $this->repository->getPaginatedFoods();
    }

    
}
