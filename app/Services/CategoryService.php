<?php

namespace App\Services;

use App\Exceptions\CategoryNotFoundException;
use App\Http\Requests\CategoryCreateRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Http\Resources\CategoryProductResource;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryService
{
    public function findAllCategories()
    {
        return CategoryResource::collection(Category::all());
    }

    public function findCategoryById($id): CategoryResource
    {
        $category = Category::find($id);
        if (is_null($category)) {
            throw new CategoryNotFoundException("category not found");
        }
        return new CategoryResource($category);
    }

    public function createCategory(CategoryCreateRequest $request): CategoryResource
    {
        $validatedData = $request->validated();
        $category = Category::create([...$validatedData]);
        return new CategoryResource($category);
    }

    public function updateCategory(int $id, CategoryUpdateRequest $request): CategoryResource
    {
        $validatedData = $request->validated();
        $category = Category::find($id);
        if (is_null($category)) {
            throw new CategoryNotFoundException("category not found");
        }
        $category->update([...$validatedData]);
        return new CategoryResource($category);
    }

    public function deleteCategory(int $id): void
    {
        $category = Category::find($id);
        if (is_null($category)) {
            throw new CategoryNotFoundException("category not found");
        }
        $category->delete();
    }

    public function getProductsByCategory(int $id): CategoryProductResource
    {
        $category = Category::find($id);
        if (is_null($category)) {
            throw new CategoryNotFoundException("category not found");
        }
        return new CategoryProductResource($category);
    }
}
