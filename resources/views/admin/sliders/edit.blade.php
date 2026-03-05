@extends('layouts.app')

@section('title', 'Редактирование слайда')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Редактирование слайда</h1>

    <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label">Заголовок</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $slider->title) }}">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">Порядок</label>
                <input type="number" name="order" class="form-control @error('order') is-invalid @enderror" value="{{ old('order', $slider->order) }}">
                @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $slider->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Ссылка</label>
                <input type="text" name="link" class="form-control @error('link') is-invalid @enderror" value="{{ old('link', $slider->link) }}" placeholder="/category/sale">
                @error('link') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Текущее изображение</label>
                <div>
                    @if($slider->image_path)
                        <img src="{{ asset('storage/' . $slider->image_path) }}" style="max-width: 300px; max-height: 150px; object-fit: cover; border: 1px solid #ddd;">
                    @else
                        <p class="text-muted">Нет изображения</p>
                    @endif
                </div>
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Новое изображение (оставьте пустым, если не хотите менять)</label>
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                <small class="text-muted">Рекомендуемый размер: 1920x600px</small>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Активен</label>
                </div>
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-dark">Сохранить</button>
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-dark">Отмена</a>
            </div>
        </div>
    </form>
</div>
@endsection