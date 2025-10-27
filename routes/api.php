<?php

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

