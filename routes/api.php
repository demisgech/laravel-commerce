<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(UserController::class)
    ->prefix('/users')
    ->group(function () {
        Route::get("", "findAll");
        Route::get("/{id}", "findById");
        Route::post("", "registerUser");
        Route::post("/{id}/change-password", "changePassword");
        Route::patch("/{id}", "updateUser");
        Route::delete("/{id}", "deleteUser");
    });

Route::controller(ProductController::class)
    ->prefix('/products')
    ->group(function () {
        Route::get("", "findAll");
        Route::get("/{id}", "findById");
        Route::post("", "createProduct");
        Route::patch("/{id}", "updateProduct");
        Route::delete("/{id}", "deleteProduct");
    });

Route::controller(CategoryController::class)
    ->prefix('/categories')
    ->group(function () {
        Route::get("", "findAll");
        Route::get("/{id}", "findById");
        Route::post("", "createCategory");
        Route::put("/{id}", "updateCategory");
        Route::delete("/{id}", "deleteCategory");

        //Get products per category
        Route::get("/{id}/products", "getProductsByCategoryId");
    });

Route::controller(CartController::class)
    ->prefix('/carts')
    ->group(function () {

//        Carts
        Route::get("", "getAllCarts");
        Route::get("/{id}", "getCartById");
        Route::post("", "createCart");
        Route::delete("/{id}", "deleteCart");

//        CartItems

        Route::get("/{id}/items", "getCartItems");
        Route::post("/{cartId}/items", "addItemToCart");
        Route::patch("/{cartId}/items/{productId}", "updateCartItem");
        Route::delete("/{cartId}/items/{productId}", "deleteCartItem");

    });
