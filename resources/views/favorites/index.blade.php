@extends('layouts.app')

@section('title', 'Избранное - CHAOS')

@section('styles')
<style>
    .favorites-header {
        padding: 20px 0;
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
    }
    
    .favorites-header h1 {
        font-size: 24px;
        font-weight: 400;
    }
    
    .favorites-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .favorite-card {
        border: 1px solid #eee;
        transition: all 0.3s;
        position: relative;
    }
    
    .favorite-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .favorite-image-container {
        position: relative;
        overflow: hidden;
    }
    
    .favorite-image {
        width: 50%;
        height: 220px;
        object-fit: cover;
    }
    
    .favorite-info {
        padding: 12px;
    }
    
    .favorite-name {
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 3px;
        height: 36px;
        overflow: hidden;
        line-height: 1.4;
    }
    
    .favorite-name a {
        color: #000;
        text-decoration: none;
    }
    
    .favorite-name a:hover {
        text-decoration: underline;
    }
    
    .favorite-article {
        color: #999;
        font-size: 10px;
        margin-bottom: 8px;
    }
    
    .favorite-price {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 10px;
    }
    
    .current-price {
        font-weight: 600;
        font-size: 14px;
        color: #000;
    }
    
    .old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 11px;
    }
    
    .add-to-cart-btn {
        background: #000;
        color: white;
        border: none;
        padding: 8px;
        width: 100%;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .add-to-cart-btn:hover {
        background: #333;
    }
    
    .remove-favorite {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 28px;
        height: 28px;
        background: white;
        border: 1px solid #eee;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        z-index: 10;
        font-size: 12px;
    }
    
    .remove-favorite:hover {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .empty-favorites {
        text-align: center;
        padding: 60px 0;
    }
    
    .empty-favorites i {
        font-size: 60px;
        color: #ddd;
        margin-bottom: 15px;
    }
    
    .empty-favorites h3 {
        font-size: 20px;
        margin-bottom: 10px;
        font-weight: 400;
    }
    
    .empty-favorites p {
        color: #999;
        margin-bottom: 20px;
        font-size: 14px;
    }
    
    .continue-shopping {
        background: #000;
        color: white;
        border: none;
        padding: 12px 25px;
        font-weight: 500;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-block;
        text-decoration: none;
        font-size: 14px;
    }
    
    .continue-shopping:hover {
        background: #333;
        color: white;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="favorites-header">
        <h1>ИЗБРАННОЕ</h1>
    </div>
    
    @if(isset($favorites) && $favorites->count() > 0)
    <div class="favorites-grid">
        @foreach($favorites as $favorite)
        <div class="favorite-card" id="favorite-{{ $favorite->id }}">
            <div class="remove-favorite" onclick="removeFromFavorites({{ $favorite->product_id }})">
                <i class="fas fa-times"></i>
            </div>
            
            <div class="favorite-image-container">
                <a href="{{ route('products.show', $favorite->product_id) }}">
                    @if($favorite->product->mainImage)
                        <img src="{{ $favorite->product->mainImage->image_url }}" 
                             class="favorite-image" 
                             alt="{{ $favorite->product->name }}">
                    @else
                        <img src="https://via.placeholder.com/180x220/eee/666?text=CHAOS" 
                             class="favorite-image" 
                             alt="{{ $favorite->product->name }}">
                    @endif
                </a>
            </div>
            
            <div class="favorite-info">
                <h3 class="favorite-name">
                    <a href="{{ route('products.show', $favorite->product_id) }}">
                        {{ $favorite->product->name }}
                    </a>
                </h3>
                <p class="favorite-article">Арт. {{ $favorite->product->article }}</p>
                
                <div class="favorite-price">
                    <span class="current-price">{{ number_format($favorite->product->price, 0, '', ' ') }} ₽</span>
                    @if($favorite->product->old_price)
                        <span class="old-price">{{ number_format($favorite->product->old_price, 0, '', ' ') }} ₽</span>
                    @endif
                </div>
                
                <button class="add-to-cart-btn" onclick="addToCart({{ $favorite->product_id }})">
                    ДОБАВИТЬ В КОРЗИНУ
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-favorites">
        <i class="far fa-heart"></i>
        <h3>В избранном пока пусто</h3>
        <p>Добавляйте понравившиеся товары в избранное</p>
        
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function removeFromFavorites(productId) {
        if (confirm('Удалить из избранного?')) {
            fetch(`/favorites/${productId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    }
    
    function addToCart(productId) {
        // Перенаправляем на страницу товара для выбора размера
        window.location.href = `/product/${productId}`;
    }
</script>
@endpush