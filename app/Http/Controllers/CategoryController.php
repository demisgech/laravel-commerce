<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryCreateRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CategoryProductResource;
use App\Models\Category;

class CategoryController extends Controller
{
    public function findAll()
    {
        return response()->json(CategoryResource::collection(Category::all()));
    }

    public function findById(int $id)
    {
        $category = Category::find($id);
        if (is_null($category)) {
            return response()->json(['error' => 'Category not found'], 404);
        }
        return response()->json(new CategoryResource($category));
    }

    public function createCategory(CategoryCreateRequest $request)
    {
        $validatedData = $request->validated();
        $category = Category::create([...$validatedData]);
        return response()->json(new CategoryResource($category));
    }

    public function updateCategory(int $id, CategoryUpdateRequest $request)
    {
        $validatedData = $request->validated();
        $category = Category::find($id);
        if (is_null($category)) {
            return response()->json(['error' => 'Category not found'], 404);
        }
        $category->update([...$validatedData]);
        return response()->json(new CategoryResource($category));
    }

    public function deleteCategory(int $id)
    {
        $category = Category::find($id);
        if (is_null($category)) {
            return response()->json(['error' => 'Category not found'], 404);
        }
        $category->delete();
        return response()->json(status: 204);
    }

    public function getProductsByCategoryId(int $id)
    {
        $category = Category::find($id);
        if (is_null($category)) {
            return response()->json(['error' => 'Category not found'], 404);
        }
        return response()->json(new CategoryProductResource($category));
    }
}
