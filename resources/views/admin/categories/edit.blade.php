@extends('layouts.app')

@section('title', 'Редактирование категории')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Редактирование категории</h1>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Название *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $category->slug) }}">
                @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Родительская категория</label>
                <select name="parent_id" class="form-control @error('parent_id') is-invalid @enderror">
                    <option value="">Нет (корневая категория)</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('parent_id', $category->parent_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Тип</label>
                <select name="type" class="form-control @error('type') is-invalid @enderror">
                    <option value="">Выберите тип</option>
                    <option value="Обувь" {{ old('type', $category->type) == 'Обувь' ? 'selected' : '' }}>Обувь</option>
                    <option value="Брюки-джинсы" {{ old('type', $category->type) == 'Брюки-джинсы' ? 'selected' : '' }}>Брюки-джинсы</option>
                    <option value="Верхняя одежда" {{ old('type', $category->type) == 'Верхняя одежда' ? 'selected' : '' }}>Верхняя одежда</option>
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Пол</label>
                <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                    <option value="">Выберите пол</option>
                    <option value="male" {{ old('gender', $category->gender) == 'male' ? 'selected' : '' }}>Мужской</option>
                    <option value="female" {{ old('gender', $category->gender) == 'female' ? 'selected' : '' }}>Женский</option>
                    <option value="unisex" {{ old('gender', $category->gender) == 'unisex' ? 'selected' : '' }}>Унисекс</option>
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $category->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Активна</label>
                </div>
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-dark">Сохранить</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark">Отмена</a>
            </div>
        </div>
    </form>
</div>
@endsection