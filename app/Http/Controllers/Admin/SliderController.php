<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    /**
     * Display a listing of the sliders.
     */
    public function index()
    {
        $sliders = Slider::orderBy('order')->paginate(15);
        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new slider.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created slider in storage.
     */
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
        
        // Загружаем изображение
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

    /**
     * Show the form for editing the specified slider.
     */
    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified slider in storage.
     */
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
        
        // Загружаем новое изображение если есть
        if ($request->hasFile('image')) {
            // Удаляем старое изображение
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

    /**
     * Remove the specified slider from storage.
     */
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        
        // Удаляем изображение
        if ($slider->image_path) {
            Storage::disk('public')->delete($slider->image_path);
        }
        
        $slider->delete();

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Слайд успешно удален');
    }
}