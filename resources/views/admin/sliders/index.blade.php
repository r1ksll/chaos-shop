@extends('layouts.app')

@section('title', 'Управление слайдером')

@section('styles')
<style>
    .slider-preview {
        width: 200px;
        height: 100px;
        object-fit: cover;
        border-radius: 5px;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Управление слайдером</h1>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-dark">+ Добавить слайд</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Изображение</th>
                        <th>Заголовок</th>
                        <th>Описание</th>
                        <th>Порядок</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sliders as $slider)
                    <tr>
                        <td>{{ $slider->id }}</td>
                        <td>
                            @if($slider->image_path)
                                <img src="{{ asset('storage/' . $slider->image_path) }}" class="slider-preview" alt="{{ $slider->title }}">
                            @else
                                <span class="text-muted">Нет фото</span>
                            @endif
                        </td>
                        <td>{{ $slider->title ?? '-' }}</td>
                        <td>{{ Str::limit($slider->description, 50) ?? '-' }}</td>
                        <td>{{ $slider->order }}</td>
                        <td>
                            @if($slider->is_active)
                                <span class="badge bg-success">Активен</span>
                            @else
                                <span class="badge bg-secondary">Неактивен</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-dark">Ред</a>
                            <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить слайд?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Уд</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="mt-3">
                {{ $sliders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection