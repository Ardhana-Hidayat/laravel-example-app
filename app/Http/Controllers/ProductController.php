<?php

namespace App\Http\Controllers;

use App\Models\Products;

class ProductController extends Controller
{
    public function products()
    {
        $product = Products::all();
        return view('products', compact('product'));
    }
}