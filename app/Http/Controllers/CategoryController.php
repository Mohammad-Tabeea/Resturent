<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use App\DTOs\CategoryDTO;
use App\Support\StorefrontCache;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $service
    ) {
    }

    public function index()
    {
    
        $categories = $this->service->getAll();

    }

    public function store(StoreCategoryRequest $request)
    {
        $dto = CategoryDTO::fromArray(
            $request->validated()
        );

        $category = $this->service->create($dto);
        StorefrontCache::invalidate();

        return redirect()
            ->with(
                'success',
                'Category created successfully.'
            );
    }

    public function show(Category $category)
    {
    }

    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ) {
        $dto = CategoryDTO::fromArray(
            $request->validated()
        );

        $this->service->update($category, $dto);
        StorefrontCache::invalidate();

        return redirect()
            ->with(
                'success',
                'Category updated successfully.'
            );
    }

    public function destroy(Category $category)
    {
        $this->service->delete($category);
        StorefrontCache::invalidate();

        return redirect()
            ->with(
                'success',
                'Category deleted successfully.'
            );
    }

    public function getActiveCategories()
    {
        $categories = $this->service->getActiveCategories();

        return view(
            'home',
            compact('categories')
        );
    }
}