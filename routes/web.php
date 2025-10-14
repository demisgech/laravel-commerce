<?php

use App\Services\UserService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return [
        'page_id' => 1,
        'name' => 'Home',
    ];
});

Route::get("/users", function () {
    return (new UserService())->getData();
});
