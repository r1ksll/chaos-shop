<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with('productImages', 'category')
            ->where('is_active', true)
            ->findOrFail($id);
        
        $product->increment('views');
        
        return view('products.show', compact('product'));
    }
}