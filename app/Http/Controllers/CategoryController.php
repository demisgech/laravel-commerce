<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryCreateRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    public function __construct(private readonly CategoryService $categoryService)
    {

    }

    public function findAll()
    {
        $categories = $this->categoryService->findAllCategories();
        return response()->json($categories);
    }

    public function findById(int $id)
    {
        $categoryResource = $this->categoryService->findCategoryById($id);
        return response()->json($categoryResource);
    }

    public function createCategory(CategoryCreateRequest $request)
    {
        $categoryResource = $this->categoryService->createCategory($request);
        return response()->json($categoryResource, 201);
    }

    public function updateCategory(int $id, CategoryUpdateRequest $request)
    {
        $categoryResource = $this->categoryService->updateCategory($id, $request);
        return response()->json($categoryResource);
    }

    public function deleteCategory(int $id)
    {
        $this->categoryService->deleteCategory($id);
        return response()->json(status: 204);
    }

    public function getProductsByCategoryId(int $id)
    {
        $categoryProductResource = $this->categoryService->getProductsByCategory($id);
        return response()->json($categoryProductResource);
    }
}
