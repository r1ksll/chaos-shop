<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::with('product.mainImage')
            ->where('user_id', auth()->id())
            ->get();
            
        return view('favorites.index', compact('favorites'));
    }
    
    public function toggle(Request $request)
    {
        $productId = $request->product_id;
        $userId = auth()->id();
        
        $existing = Favorite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
            
        if ($existing) {
            $existing->delete();
            return response()->json(['success' => true, 'action' => 'removed']);
        } else {
            Favorite::create([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            return response()->json(['success' => true, 'action' => 'added']);
        }
    }
    
    public function remove($productId)
    {
        Favorite::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->delete();
            
        return response()->json(['success' => true]);
    }
}