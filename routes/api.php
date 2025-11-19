<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::put('/cart/{id}', [CartController::class, 'update']);  
Route::delete('/cart/{id}', [CartController::class, 'destroy']); 

