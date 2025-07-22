<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(){
        return 'Product Controller';
    }

    public function productDetail(int $id){
        return 'Product Controller '.$id;
    }
}

