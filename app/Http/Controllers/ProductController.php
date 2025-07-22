<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(){
        return view('product-list');
    }

    public function productDetail(int $id){
        return view('product-details',["id"=>$id]);
    }
}

