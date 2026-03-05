<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product.mainImage')
            ->where('user_id', auth()->id())
            ->get();
            
        return view('cart.index', compact('cartItems'));
    }
    
    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'size' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $existingItem = CartItem::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('selected_size', $data['size'])
            ->first();
        
        if ($existingItem) {
            $existingItem->increment('quantity', $data['quantity']);
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'selected_size' => $data['size'],
                'selected_color' => null,
                'quantity' => $data['quantity']
            ]);
        }
        
        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину');
    }
    
    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }
        
        $data = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        $cartItem->update(['quantity' => $data['quantity']]);
        
        return response()->json(['success' => true]);
    }
    
    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }
        
        $cartItem->delete();
        
        return response()->json(['success' => true]);
    }
    
    public function checkout()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }
        
        return view('cart.checkout', compact('cartItems'));
    }
}