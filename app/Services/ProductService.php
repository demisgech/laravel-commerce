<?php

namespace App\Services;

use App\Exceptions\ProductNotFoundException;
use App\Http\Requests\ProductCreateRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductService
{
    public function findAllProducts()
    {
        return ProductResource::collection(Product::all());
    }

    public function findProductById(int $id): ProductResource
    {
        $product = Product::find($id);
        if (!$product) {
            throw new ProductNotFoundException("Product not found");
        }
        return new ProductResource($product);
    }

    public function createProduct(ProductCreateRequest $request): ProductResource
    {
        $validatedData = $request->validated();
        $product = Product::create([...$validatedData]);
        return new ProductResource($product);
    }

    public function updateProduct(int $id, ProductUpdateRequest $request): ProductResource
    {
        $validatedData = $request->validated();
        $product = Product::find($id);
        if (!$product) {
            throw new ProductNotFoundException("Product not found");
        }
        $product->update([...$validatedData]);
        return new ProductResource($product);
    }

    public function deleteProduct(int $id): void
    {
        $product = Product::find($id);
        if (!$product) {
            throw new ProductNotFoundException("Product not found");
        }
        $product->delete();
    }
}
