@extends('layouts.app')

@section('title', 'Редактирование товара')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Редактирование товара</h1>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Артикул *</label>
                <input type="text" name="article" class="form-control @error('article') is-invalid @enderror" value="{{ old('article', $product->article) }}" required>
                @error('article') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Название *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Категория *</label>
                <select name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                    <option value="">Выберите категорию</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Цена *</label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" step="0.01" required>
                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Старая цена</label>
                <input type="number" name="old_price" class="form-control @error('old_price') is-invalid @enderror" value="{{ old('old_price', $product->old_price) }}" step="0.01">
                @error('old_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Количество *</label>
                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" required>
                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Размеры (через запятую)</label>
                <input type="text" name="sizes" class="form-control @error('sizes') is-invalid @enderror" value="{{ old('sizes', $product->sizes) }}" placeholder="XS,S,M,L,XL">
                @error('sizes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Цвета (через запятую)</label>
                <input type="text" name="colors" class="form-control @error('colors') is-invalid @enderror" value="{{ old('colors', $product->colors) }}" placeholder="Черный,Синий,Красный">
                @error('colors') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Материал</label>
                <input type="text" name="material" class="form-control @error('material') is-invalid @enderror" value="{{ old('material', $product->material) }}">
                @error('material') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Описание *</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" required>{{ old('description', $product->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Текущие изображения</label>
                <div class="row">
                    @forelse($product->productImages as $image)
                    <div class="col-md-2 mb-2">
                        <img src="{{ $image->image_url }}" class="img-thumbnail" style="width: 100%; height: 100px; object-fit: cover;">
                        <small class="d-block text-center">
                            @if($image->is_main) <span class="badge bg-dark">Главное</span> @endif
                        </small>
                    </div>
                    @empty
                    <div class="col-12">
                        <p class="text-muted">Нет изображений</p>
                    </div>
                    @endforelse
                </div>
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Добавить новые изображения</label>
                <input type="file" name="images[]" class="form-control @error('images.*') is-invalid @enderror" multiple accept="image/*">
                <small class="text-muted">Можно выбрать несколько изображений.</small>
                @error('images.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_active" class="form-check-input" value="1" id="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Активен</label>
                </div>
                
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_new" class="form-check-input" value="1" id="is_new" {{ old('is_new', $product->is_new) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_new">Новинка</label>
                </div>
                
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_popular" class="form-check-input" value="1" id="is_popular" {{ old('is_popular', $product->is_popular) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_popular">Популярный</label>
                </div>
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-dark">Сохранить изменения</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark">Отмена</a>
            </div>
        </div>
    </form>
</div>
@endsection