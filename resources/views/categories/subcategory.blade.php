@extends('layouts.app')

@section('title', $subcategory->name . ' - ' . $parentCategory->name . ' - CHAOS')

@section('styles')
<style>
    .breadcrumb {
        background: transparent;
        padding: 15px 0;
        margin-bottom: 20px;
    }
    
    .breadcrumb-item a {
        color: #666;
        text-decoration: none;
    }
    
    .breadcrumb-item.active {
        color: #000;
        font-weight: 500;
    }
    
    .subcategory-header {
        padding: 20px 0;
        margin-bottom: 30px;
    }
    
    .subcategory-title {
        font-size: 28px;
        font-weight: 300;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')


<nav aria-label="breadcrumb" class="container mt-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categories.show', $parentCategory->slug) }}">{{ $parentCategory->name }}</a></li>
        <li class="breadcrumb-item active">{{ $subcategory->name }}</li>
    </ol>
</nav>

<div class="subcategory-header container">
    <h1 class="subcategory-title">{{ $subcategory->name }}</h1>
    @if($subcategory->description)
        <p class="text-muted">{{ $subcategory->description }}</p>
    @endif
</div>


@include('categories.show', ['category' => $subcategory, 'products' => $products])
@endsection