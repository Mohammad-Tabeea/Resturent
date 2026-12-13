<?php

namespace App\Repositories\Eloquent;

use App\DTOs\CategoryDTO;
use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAll()
    {
        return Category::latest()->paginate();
    }

    public function find(int $id): Category
    {
        return Category::findOrFail($id);
    }

    public function create(CategoryDTO $dto): Category
    {
        return Category::create([
            'name' => $dto->name,
            'image' => $dto->image,
            'is_active' => $dto->is_active,
        ]);
    }

    public function update(Category $category, CategoryDTO $dto): Category
    {
        $category->update([
            'name' => $dto->name,
            'image' => $dto->image,
            'is_active' => $dto->is_active,
        ]);

        return $category->fresh();
    }

    public function delete(Category $category): bool
    {
        return $category->delete();
    }

    public function getActiveCategories()
    {
        return Category::where('is_active', true)
            ->get();
    }
}
