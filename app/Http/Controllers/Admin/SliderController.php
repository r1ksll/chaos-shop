<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    
    public function index()
    {
        $sliders = Slider::orderBy('order')->paginate(15);
        return view('admin.sliders.index', compact('sliders'));
    }

    
    public function create()
    {
        return view('admin.sliders.create');
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link' => 'nullable|string|max:500',
            'order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        $data = $request->except('image');
        
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('sliders', 'public');
            $data['image_path'] = $path;
        }
        
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        
        if (empty($data['order'])) {
            $data['order'] = Slider::max('order') + 1;
        }

        Slider::create($data);

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Слайд успешно создан');
    }

   
    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.sliders.edit', compact('slider'));
    }

    
    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link' => 'nullable|string|max:500',
            'order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        $data = $request->except('image');
        
        
        if ($request->hasFile('image')) {
            
            if ($slider->image_path) {
                Storage::disk('public')->delete($slider->image_path);
            }
            $path = $request->file('image')->store('sliders', 'public');
            $data['image_path'] = $path;
        }
        
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $slider->update($data);

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Слайд успешно обновлен');
    }

    
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        
        
        if ($slider->image_path) {
            Storage::disk('public')->delete($slider->image_path);
        }
        
        $slider->delete();

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Слайд успешно удален');
    }
}