<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;


use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class,'show']);

Route::get('/product', [ProductController::class,'show']);

Route::get('/product/{id}', [ProductController::class,'productDetail']);

Route::get('/cart', [CartController::class,'show']);