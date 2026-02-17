@extends('layouts.app')

@section('title', 'Избранное - CHAOS')

@section('styles')
<style>
    .favorites-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }
    
    .favorite-card {
        border: 1px solid #eee;
        transition: all 0.3s;
        position: relative;
    }
    
    .favorite-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .favorite-image {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }
    
    .favorite-info {
        padding: 15px;
    }
    
    .favorite-name {
        font-size: 14px;
        margin-bottom: 5px;
        height: 40px;
        overflow: hidden;
    }
    
    .favorite-article {
        color: #999;
        font-size: 11px;
        margin-bottom: 10px;
    }
    
    .favorite-price {
        font-weight: 600;
        font-size: 16px;
    }
    
    .favorite-old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 12px;
        margin-left: 8px;
    }
    
    .remove-favorite {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 35px;
        height: 35px;
        background: white;
        border: 1px solid #eee;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        z-index: 10;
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
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <h1 class="mb-4">ИЗБРАННОЕ</h1>
    
    @if(isset($favorites) && $favorites->count() > 0)
    <div class="favorites-grid">
        @foreach($favorites as $favorite)
        <div class="favorite-card" id="favorite-{{ $favorite->id }}">
            <div class="remove-favorite" onclick="removeFromFavorites({{ $favorite->product_id }}, this)">
                <i class="fas fa-times"></i>
            </div>
            
            <a href="{{ route('products.show', $favorite->product_id) }}" class="text-decoration-none text-dark">
                @if($favorite->product->mainImage)
                    <img src="{{ $favorite->product->mainImage->image_url }}" 
                         class="favorite-image" 
                         alt="{{ $favorite->product->name }}">
                @else
                    <img src="https://via.placeholder.com/350x400/eee/666?text=CHAOS" 
                         class="favorite-image" 
                         alt="{{ $favorite->product->name }}">
                @endif
                
                <div class="favorite-info">
                    <h3 class="favorite-name">{{ $favorite->product->name }}</h3>
                    <p class="favorite-article">Арт. {{ $favorite->product->article }}</p>
                    
                    <div class="favorite-price">
                        {{ number_format($favorite->product->price, 0, '', ' ') }} RUB
                        @if($favorite->product->old_price)
                            <span class="favorite-old-price">
                                {{ number_format($favorite->product->old_price, 0, '', ' ') }} RUB
                            </span>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-favorites">
        <i class="far fa-heart"></i>
        <h3>В избранном пока пусто</h3>
        <p class="text-muted mb-4">Добавляйте товары в избранное, чтобы не потерять их</p>
        <a href="{{ route('shop.index') }}" class="btn btn-dark px-5 py-3">
            ПЕРЕЙТИ В КАТАЛОГ
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function removeFromFavorites(productId, element) {
        if (confirm('Удалить из избранного?')) {
            fetch(`/favorites/${productId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const card = element.closest('.favorite-card');
                    card.remove();
                    
                   
                    if (document.querySelectorAll('.favorite-card').length === 0) {
                        location.reload();
                    }
                }
            });
        }
    }
</script>
@endsection