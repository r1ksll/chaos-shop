<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($article)
    {
        $product = Product::where('article', $article)->firstOrFail();
        return view('products.show', compact('product'));
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $products = Product::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('article', 'like', "%{$query}%")
            ->paginate(12);
            
        return view('products.search', compact('products', 'query'));
    }
}