<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductCreateRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductController extends Controller
{
    public function findAll()
    {
        return response()->json(ProductResource::collection(Product::all()));
    }

    public function findById(int $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        return response()->json(new ProductResource($product));
    }

    public function createProduct(ProductCreateRequest $request)
    {
        $validatedData = $request->validated();
        $product = Product::create([...$validatedData]);
        return response()->json(new ProductResource($product), 201);
    }

    public function updateProduct(int $id, ProductUpdateRequest $request)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        $validatedData = $request->validated();
        $product->update([...$validatedData]);
        return response()->json(new ProductResource($product));
    }

    public function deleteProduct(int $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        $product->delete();
        return response()->json(status: 204);
    }
}
