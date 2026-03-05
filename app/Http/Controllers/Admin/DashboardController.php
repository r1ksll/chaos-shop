<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Slider;

class DashboardController extends Controller
{
    public function index()
    {
        
        if (!auth()->user()->is_admin) {
            abort(403, 'Доступ запрещен');
        }
        
        $productsCount = Product::count();
        $categoriesCount = Category::count();
        $usersCount = User::count();
        $slidersCount = Slider::count();
        
        $recentProducts = Product::latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'productsCount', 
            'categoriesCount', 
            'usersCount', 
            'slidersCount',
            'recentProducts',
            'recentUsers'
        ));
    }
}