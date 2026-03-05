<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    
    public function index()
    {
        $products = Product::with('category', 'mainImage')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'article' => 'required|string|max:50|unique:products',
            'name' => 'required|string|max:200',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'sizes' => 'nullable|string',
            'colors' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'material' => 'nullable|string|max:100',
            'is_active' => 'sometimes|boolean',
            'is_new' => 'sometimes|boolean',
            'is_popular' => 'sometimes|boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_new'] = $request->has('is_new') ? 1 : 0;
        $data['is_popular'] = $request->has('is_popular') ? 1 : 0;

        $product = Product::create($data);

        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => $index === 0 ? 1 : 0,
                    'order_num' => $index
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Товар успешно создан');
    }

   
    public function edit($id)
    {
        $product = Product::with('productImages', 'category')->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'article' => 'required|string|max:50|unique:products,article,' . $id,
            'name' => 'required|string|max:200',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'sizes' => 'nullable|string',
            'colors' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'material' => 'nullable|string|max:100',
            'is_active' => 'sometimes|boolean',
            'is_new' => 'sometimes|boolean',
            'is_popular' => 'sometimes|boolean',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_new'] = $request->has('is_new') ? 1 : 0;
        $data['is_popular'] = $request->has('is_popular') ? 1 : 0;

        $product->update($data);

        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => ($product->productImages->count() === 0 && $index === 0) ? 1 : 0,
                    'order_num' => $product->productImages->count() + $index
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Товар успешно обновлен');
    }

    
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        
        foreach ($product->productImages as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Товар успешно удален');
    }
}