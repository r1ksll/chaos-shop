@extends('layouts.app')

@section('title', 'Управление товарами')

@section('styles')
<style>
    .admin-table img {
        width: 50px;
        height: 50px;
        object-fit: cover;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Управление товарами</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-dark">+ Добавить товар</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Изображение</th>
                        <th>Артикул</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Старая цена</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->mainImage)
                                <img src="{{ $product->mainImage->image_url }}" alt="{{ $product->name }}">
                            @else
                                <span class="text-muted">Нет фото</span>
                            @endif
                        </td>
                        <td>{{ $product->article }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? 'Без категории' }}</td>
                        <td>
                            @php
                                $price = is_numeric($product->price) ? $product->price : 0;
                            @endphp
                            {{ number_format($price, 0, '', ' ') }} ₽
                        </td>
                        <td>
                            @if($product->old_price && is_numeric($product->old_price) && $product->old_price > 0)
                                @php
                                    $oldPrice = is_numeric($product->old_price) ? $product->old_price : 0;
                                @endphp
                                {{ number_format($oldPrice, 0, '', ' ') }} ₽
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success">Активен</span>
                            @else
                                <span class="badge bg-secondary">Неактивен</span>
                            @endif
                            
                            @if($product->is_new)
                                <span class="badge bg-info">NEW</span>
                            @endif
                            
                            @if($product->is_popular)
                                <span class="badge bg-warning">Популярный</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-dark">Ред</a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить товар?')">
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
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection