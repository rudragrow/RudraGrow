<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        return view('products', compact('products'));
    }

    public function show(Product $product)
    {
        return view('product-show', compact('product'));
    }
}