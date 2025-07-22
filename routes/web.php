<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'homepage';
});


Route::get('/product', function () {
    return 'Liste des produits';
});

Route::get('/product/{id}', function (int $id) {
    return 'Fiche du produits '.$id;
});

Route::get('/cart', function () {
    return 'Panier';
});