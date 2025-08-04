<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController
{
    public function index()
    {
        return view('products.index');
    }

    // (add more later)
}
