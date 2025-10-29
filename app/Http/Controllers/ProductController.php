<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductCreateRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService)
    {

    }

    public function findAll()
    {
        $products = $this->productService->findAllProducts();
        return response()->json($products);
    }

    public function findById(int $id)
    {
        $productResource = $this->productService->findProductById($id);
        return response()->json($productResource);
    }

    public function createProduct(ProductCreateRequest $request)
    {
        $productResource = $this->productService->createProduct($request);
        return response()->json($productResource, 201);
    }

    public function updateProduct(int $id, ProductUpdateRequest $request)
    {
        $productResource = $this->productService->updateProduct($id, $request);
        return response()->json($productResource);
    }

    public function deleteProduct(int $id)
    {
        $this->productService->deleteProduct($id);
//        return response()->json(status: 204);
        return response()->noContent();
    }
}
