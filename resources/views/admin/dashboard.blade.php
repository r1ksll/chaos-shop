@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Панель управления CHAOS</h1>
    
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <h5 class="card-title">Товары</h5>
                    <p class="display-6">{{\App\Models\Product::count()}}</p>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light">Управлять</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <h5 class="card-title">Категории</h5>
                    <p class="display-6">{{\App\Models\Category::count()}}</p>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Управлять</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <h5 class="card-title">Слайдер</h5>
                    <p class="display-6">{{\App\Models\Slider::count()}}</p>
                    <a href="{{ route('admin.sliders.index') }}" class="btn btn-light">Управлять</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <h5 class="card-title">Пользователи</h5>
                    <p class="display-6">{{\App\Models\User::count()}}</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light">Управлять</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection