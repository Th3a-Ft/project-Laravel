<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;


use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class,'show']);

Route::get('/product', [ProductController::class,'show']);

Route::get('/product/{id}', [ProductController::class,'productDetail']);


/* Route::get('/product/{id}', function (int $id) {
    return 'Fiche du produit '.$id;
}); */

Route::get('/cart', [CartController::class,'show']);