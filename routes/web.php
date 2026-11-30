<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/hi', function () {
    return view('index');
});


Route::get('/cat', [CategoryController::class, 'index']);
