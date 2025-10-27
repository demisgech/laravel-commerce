<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/users', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::controller(UserController::class)
    ->prefix('/users')
    ->group(function () {
   Route::get("","findAll");
   Route::get("/{id}","findById");
   Route::post("","registerUser");
   Route::post("/{id}/change-password","changePassword");
   Route::patch("/{id}","updateUser");
   Route::delete("/{id}","deleteUser");
});


//Route::controller(UserController::class)->group(function () {
//    Route::get("/users", "findAll");
//    Route::get("/users/{id}", "findById");
//    Route::post("/users", "registerUser");
//    Route::post("/users/{id}/change-password", "changePassword");
//    Route::put("/users/{id}", "updateUser");
//    Route::delete("/users/{id}", "deleteUser");
//});

