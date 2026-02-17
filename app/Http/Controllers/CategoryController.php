<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug, Request $request)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        // Базовый запрос товаров
        $query = Product::query();
        
        // Если это родительская категория, показываем товары всех подкатегорий
        if (is_null($category->parent_id)) {
            $categoryIds = $category->children()->pluck('id')->toArray();
            $categoryIds[] = $category->id;
            $query->whereIn('category_id', $categoryIds);
        } else {
            $query->where('category_id', $category->id);
        }
        
        // Фильтрация
        if ($request->has('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        
        if ($request->has('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        
        // Сортировка
        switch ($request->get('sort', 'newest')) {
            case 'price-low':
                $query->orderBy('price', 'asc');
                break;
            case 'price-high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('is_popular', 'desc')->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $products = $query->paginate(12);
        $subcategories = $category->children;
        
        return view('categories.show', compact('category', 'products', 'subcategories'));
    }
    
    public function showSubcategory($parentSlug, $subSlug, Request $request)
    {
        $parentCategory = Category::where('slug', $parentSlug)->firstOrFail();
        $subcategory = Category::where('slug', $subSlug)
            ->where('parent_id', $parentCategory->id)
            ->firstOrFail();
        
        // Базовый запрос товаров
        $query = Product::where('category_id', $subcategory->id);
        
        // Фильтрация
        if ($request->has('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        
        if ($request->has('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        
        // Сортировка
        switch ($request->get('sort', 'newest')) {
            case 'price-low':
                $query->orderBy('price', 'asc');
                break;
            case 'price-high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('is_popular', 'desc')->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $products = $query->paginate(12);
        
        return view('categories.subcategory', compact('parentCategory', 'subcategory', 'products'));
    }
}