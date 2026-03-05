<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->with('mainImage')
            ->paginate(8);
            
        return view('shop.index', compact('products'));
    }
}