<?php

namespace App\Repositories\Interfaces;

use App\DTOs\CategoryDTO;
use App\Models\Category;

interface CategoryRepositoryInterface
{
    public function getAll();

    public function find(int $id): Category;

    public function create(CategoryDTO $dto): Category;

    public function update(Category $category, CategoryDTO $dto): Category;

    public function delete(Category $category): bool;

    public function getActiveCategories();
}
