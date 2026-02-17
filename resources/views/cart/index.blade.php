@extends('layouts.app')

@section('title', 'Корзина - CHAOS')

@section('styles')
<style>
    .cart-item {
        padding: 20px 0;
        border-bottom: 1px solid #eee;
    }
    
    .cart-item-image {
        width: 120px;
        height: 160px;
        object-fit: cover;
    }
    
    .cart-item-details {
        padding-left: 20px;
    }
    
    .cart-item-title {
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 5px;
    }
    
    .cart-item-article {
        color: #999;
        font-size: 12px;
        margin-bottom: 10px;
    }
    
    .cart-item-price {
        font-weight: 600;
        font-size: 18px;
        color: #000;
    }
    
    .cart-item-old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 14px;
        margin-left: 10px;
    }
    
    .cart-item-attributes {
        display: flex;
        gap: 20px;
        margin: 10px 0;
    }
    
    .cart-item-attribute {
        background: #f5f5f5;
        padding: 5px 10px;
        border-radius: 3px;
        font-size: 13px;
    }
    
    .quantity-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .quantity-btn {
        width: 30px;
        height: 30px;
        border: 1px solid #ddd;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .quantity-btn:hover {
        border-color: #000;
        background: #000;
        color: white;
    }
    
    .quantity-input {
        width: 50px;
        text-align: center;
        border: 1px solid #ddd;
        padding: 5px;
    }
    
    .remove-item {
        color: #999;
        cursor: pointer;
        transition: color 0.3s;
    }
    
    .remove-item:hover {
        color: #dc3545;
    }
    
    .cart-summary {
        background: #f9f9f9;
        padding: 30px;
        position: sticky;
        top: 20px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .summary-total {
        font-size: 20px;
        font-weight: 700;
    }
    
    .checkout-btn {
        background: #000;
        color: white;
        border: none;
        padding: 15px;
        width: 100%;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 20px;
        transition: all 0.3s;
    }
    
    .checkout-btn:hover {
        background: #333;
    }
    
    .empty-cart {
        text-align: center;
        padding: 60px 0;
    }
    
    .empty-cart i {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <h1 class="mb-4">КОРЗИНА</h1>
    
    @if(isset($cartItems) && $cartItems->count() > 0)
    <div class="row">
        <div class="col-lg-8">
            @foreach($cartItems as $item)
            <div class="cart-item d-flex" id="cart-item-{{ $item->id }}">
                <div>
                    @if($item->product->mainImage)
                        <img src="{{ $item->product->mainImage->image_url }}" 
                             class="cart-item-image" 
                             alt="{{ $item->product->name }}">
                    @else
                        <img src="https://via.placeholder.com/120x160/eee/666?text=CHAOS" 
                             class="cart-item-image" 
                             alt="{{ $item->product->name }}">
                    @endif
                </div>
                
                <div class="cart-item-details flex-grow-1">
                    <h3 class="cart-item-title">{{ $item->product->name }}</h3>
                    <p class="cart-item-article">Арт. {{ $item->product->article }}</p>
                    
                    <div class="cart-item-attributes">
                        @if($item->selected_size)
                        <span class="cart-item-attribute">Размер: {{ $item->selected_size }}</span>
                        @endif
                        
                        @if($item->selected_color)
                        <span class="cart-item-attribute">Цвет: {{ $item->selected_color }}</span>
                        @endif
                    </div>
                    
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <div class="quantity-control">
                            <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, -1)">-</button>
                            <input type="text" class="quantity-input" id="quantity-{{ $item->id }}" 
                                   value="{{ $item->quantity }}" readonly data-max="{{ $item->product->stock }}">
                            <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, 1)">+</button>
                        </div>
                        
                        <div class="text-end">
                            <span class="cart-item-price">
                                {{ number_format($item->product->price * $item->quantity, 0, '', ' ') }} RUB
                            </span>
                            @if($item->product->old_price)
                                <span class="cart-item-old-price">
                                    {{ number_format($item->product->old_price * $item->quantity, 0, '', ' ') }} RUB
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="ms-3">
                    <span class="remove-item" onclick="removeFromCart({{ $item->id }})">
                        <i class="fas fa-times"></i>
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="col-lg-4">
            <div class="cart-summary">
                <h4 class="mb-4">Ваш заказ</h4>
                
                @php
                    $subtotal = $cartItems->sum(function($item) {
                        return $item->product->price * $item->quantity;
                    });
                @endphp
                
                <div class="summary-row">
                    <span>Товары ({{ $cartItems->sum('quantity') }} шт.)</span>
                    <span>{{ number_format($subtotal, 0, '', ' ') }} RUB</span>
                </div>
                
                <div class="summary-row">
                    <span>Доставка</span>
                    <span>Бесплатно</span>
                </div>
                
                <div class="summary-row summary-total">
                    <span>ИТОГО</span>
                    <span>{{ number_format($subtotal, 0, '', ' ') }} RUB</span>
                </div>
                
                <button class="checkout-btn" onclick="proceedToCheckout()">
                    ОФОРМЛЕНИЕ ЗАКАЗА
                </button>
                
                <p class="text-muted small mt-3 text-center">
                    Стоимость доставки будет рассчитана на следующем шаге
                </p>
            </div>
        </div>
    </div>
    @else
    <div class="empty-cart">
        <i class="fas fa-shopping-bag"></i>
        <h3>Ваша корзина пуста</h3>
        <p class="text-muted mb-4">Добавьте товары в корзину, чтобы оформить заказ</p>
        <a href="{{ route('shop.index') }}" class="btn btn-dark px-5 py-3">
            ПЕРЕЙТИ В КАТАЛОГ
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function updateQuantity(cartItemId, change) {
        const input = document.getElementById('quantity-' + cartItemId);
        let currentValue = parseInt(input.value);
        let newValue = currentValue + change;
        const max = parseInt(input.dataset.max);
        
        if (newValue < 1) newValue = 1;
        if (newValue > max) newValue = max;
        
        if (newValue !== currentValue) {
           
            fetch(`/cart/update/${cartItemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
    }
    
    function removeFromCart(cartItemId) {
        if (confirm('Удалить товар из корзины?')) {
            fetch(`/cart/remove/${cartItemId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('cart-item-' + cartItemId).remove();
                    location.reload();
                }
            });
        }
    }
    
    function proceedToCheckout() {
        window.location.href = '{{ route("cart.checkout") }}';
    }
</script>
@endsection