<?php

namespace App\Services;

use App\DTOs\CategoryDTO;
use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $repository
    ) {
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function create(CategoryDTO $dto)
    {
        return $this->repository->create($dto);
    }

    public function update(Category $category, CategoryDTO $dto)
    {
        return $this->repository->update($category, $dto);
    }

    public function delete(Category $category)
    {
        return $this->repository->delete($category);
    }

    public function getActiveCategories()
    {
        return $this->repository->getActiveCategories();
    }
}
