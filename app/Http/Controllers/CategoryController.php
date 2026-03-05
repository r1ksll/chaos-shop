<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        if ($category->hasChildren()) {
            $categoryIds = $category->children()->pluck('id')->toArray();
            $categoryIds[] = $category->id; 
            
            $products = Product::whereIn('category_id', $categoryIds)
                ->where('is_active', true)
                ->with('mainImage')
                ->paginate(8);
        } else {
            $products = $category->products()
                ->where('is_active', true)
                ->with('mainImage')
                ->paginate(8);
        }
        
        return view('categories.show', compact('category', 'products'));
    }
    
    public function showSubcategory($parent_slug, $sub_slug)
    {
        $parentCategory = Category::where('slug', $parent_slug)->firstOrFail();
        $subcategory = Category::where('slug', $sub_slug)
            ->where('parent_id', $parentCategory->id)
            ->firstOrFail();
        
        $products = $subcategory->products()
            ->where('is_active', true)
            ->with('mainImage')
            ->paginate(8);
        
        return view('categories.subcategory', compact('parentCategory', 'subcategory', 'products'));
    }
}