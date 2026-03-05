@extends('layouts.app')

@section('title', 'Корзина - CHAOS')

@section('styles')
<style>
    .cart-header {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
        margin-bottom: 15px;
    }
    
    .cart-header h1 {
        font-size: 20px;
        font-weight: 400;
        margin: 0;
    }
    
    .cart-item {
        padding: 12px 0;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .cart-item-image {
        width: 60px !important;
        height: 80px !important;
        object-fit: cover;
        border: 1px solid #eee;
    }
    
    .cart-item-info {
        flex: 1;
    }
    
    .cart-item-title {
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 2px;
        line-height: 1.3;
    }
    
    .cart-item-title a {
        color: #000;
        text-decoration: none;
    }
    
    .cart-item-article {
        color: #999;
        font-size: 10px;
        margin-bottom: 4px;
    }
    
    .cart-item-attributes {
        display: flex;
        gap: 8px;
        margin-bottom: 4px;
    }
    
    .cart-item-attribute {
        background: #f5f5f5;
        padding: 2px 6px;
        font-size: 10px;
        border-radius: 2px;
    }
    
    .cart-item-price {
        font-weight: 600;
        font-size: 13px;
        color: #000;
    }
    
    .cart-item-old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 11px;
        margin-left: 5px;
    }
    
    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .quantity-control {
        display: flex;
        align-items: center;
        gap: 2px;
    }
    
    .quantity-btn {
        width: 22px;
        height: 22px;
        border: 1px solid #ddd;
        background: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        transition: all 0.3s;
        padding: 0;
    }
    
    .quantity-btn:hover {
        background: #f5f5f5;
        border-color: #999;
    }
    
    .quantity-input {
        width: 35px;
        text-align: center;
        border: 1px solid #ddd;
        padding: 2px;
        font-size: 11px;
        height: 22px;
    }
    
    .remove-btn {
        color: #999;
        cursor: pointer;
        transition: color 0.3s;
        font-size: 14px;
    }
    
    .remove-btn:hover {
        color: #dc3545;
    }
    
    .cart-summary {
        background: #f9f9f9;
        padding: 15px;
        margin-top: 15px;
    }
    
    .summary-title {
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 12px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        padding-bottom: 8px;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }
    
    .summary-total {
        font-size: 16px;
        font-weight: 600;
        border-bottom: none;
        padding-bottom: 0;
        margin-top: 5px;
    }
    
    .checkout-btn {
        background: #000;
        color: white;
        border: none;
        padding: 10px;
        width: 100%;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 12px;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 13px;
    }
    
    .empty-cart {
        text-align: center;
        padding: 40px 0;
    }
    
    .empty-cart i {
        font-size: 50px;
        color: #ddd;
        margin-bottom: 10px;
    }
    
    .empty-cart h3 {
        font-size: 18px;
        margin-bottom: 8px;
        font-weight: 400;
    }
    
    .empty-cart p {
        color: #999;
        margin-bottom: 15px;
        font-size: 13px;
    }
    
    .continue-shopping {
        background: #000;
        color: white;
        border: none;
        padding: 10px 20px;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 12px;
        display: inline-block;
        text-decoration: none;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="cart-header">
        <h1>КОРЗИНА</h1>
    </div>
    
    @if(isset($cartItems) && $cartItems->count() > 0)
    <div class="row">
        <div class="col-lg-8">
            @foreach($cartItems as $item)
            <div class="cart-item" id="cart-item-{{ $item->id }}">
                <div>
                    @if($item->product->mainImage)
                        <img src="{{ $item->product->mainImage->image_url }}" 
                             class="cart-item-image" 
                             alt="{{ $item->product->name }}">
                    @else
                        <img src="https://via.placeholder.com/60x80/eee/666?text=CHAOS" 
                             class="cart-item-image" 
                             alt="{{ $item->product->name }}">
                    @endif
                </div>
                
                <div class="cart-item-info">
                    <h3 class="cart-item-title">
                        <a href="{{ route('products.show', $item->product->id) }}">
                            {{ $item->product->name }}
                        </a>
                    </h3>
                    <p class="cart-item-article">Арт. {{ $item->product->article }}</p>
                    
                    <div class="cart-item-attributes">
                        @if($item->selected_size)
                        <span class="cart-item-attribute">Размер: {{ $item->selected_size }}</span>
                        @endif
                    </div>
                    
                    <div class="cart-item-price">
                        {{ number_format($item->product->price * $item->quantity, 0, '', ' ') }} ₽
                        @if($item->product->old_price)
                            <span class="cart-item-old-price">
                                {{ number_format($item->product->old_price * $item->quantity, 0, '', ' ') }} ₽
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="cart-item-actions">
                    <div class="quantity-control">
                        <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, -1)">−</button>
                        <input type="text" class="quantity-input" id="quantity-{{ $item->id }}" 
                               value="{{ $item->quantity }}" readonly>
                        <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, 1)">+</button>
                    </div>
                    
                    <span class="remove-btn" onclick="removeFromCart({{ $item->id }})">
                        <i class="fas fa-trash-alt"></i>
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="col-lg-4">
            <div class="cart-summary">
                <h4 class="summary-title">ИТОГО</h4>
                
                @php
                    $subtotal = $cartItems->sum(function($item) {
                        return $item->product->price * $item->quantity;
                    });
                    
                    $totalItems = $cartItems->sum('quantity');
                @endphp
                
                <div class="summary-row">
                    <span>Товары ({{ $totalItems }} шт.)</span>
                    <span>{{ number_format($subtotal, 0, '', ' ') }} ₽</span>
                </div>
                
                <div class="summary-row">
                    <span>Доставка</span>
                    <span>Бесплатно</span>
                </div>
                
                <div class="summary-row summary-total">
                    <span>К ОПЛАТЕ</span>
                    <span>{{ number_format($subtotal, 0, '', ' ') }} ₽</span>
                </div>
                
                <button class="checkout-btn" onclick="window.location.href='{{ route('cart.checkout') }}'">
                    ОФОРМИТЬ ЗАКАЗ
                </button>
            </div>
        </div>
    </div>
    @else
    <div class="empty-cart">
        <i class="fas fa-shopping-bag"></i>
        <h3>Корзина пуста</h3>
        <p>Добавьте товары в корзину, чтобы оформить заказ</p>
       
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function updateQuantity(cartItemId, change) {
        const input = document.getElementById('quantity-' + cartItemId);
        let currentValue = parseInt(input.value);
        let newValue = currentValue + change;
        
        if (newValue < 1) newValue = 1;
        if (newValue > 10) newValue = 10;
        
        fetch(`/cart/update/${cartItemId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ quantity: newValue })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
    
    function removeFromCart(cartItemId) {
        if (confirm('Удалить товар из корзины?')) {
            fetch(`/cart/remove/${cartItemId}`, {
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
</script>
@endpush