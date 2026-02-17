@extends('layouts.app')

@section('title', 'Оформление заказа - CHAOS')

@section('styles')
<style>
    .checkout-section {
        padding: 40px 0;
        border-bottom: 1px solid #eee;
    }
    
    .checkout-title {
        font-size: 20px;
        margin-bottom: 20px;
        font-weight: 500;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-control {
        border: 1px solid #ddd;
        padding: 12px 15px;
        border-radius: 0;
    }
    
    .form-control:focus {
        border-color: #000;
        box-shadow: none;
    }
    
    .order-summary {
        background: #f9f9f9;
        padding: 30px;
        position: sticky;
        top: 20px;
    }
    
    .order-item {
        display: flex;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }
    
    .order-item-image {
        width: 80px;
        height: 100px;
        object-fit: cover;
    }
    
    .order-item-details {
        flex: 1;
    }
    
    .order-item-name {
        font-weight: 500;
        margin-bottom: 5px;
    }
    
    .order-item-attr {
        color: #999;
        font-size: 12px;
        margin-bottom: 5px;
    }
    
    .order-item-price {
        font-weight: 600;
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
        border-bottom: none;
    }
    
    .place-order-btn {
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
    
    .place-order-btn:hover {
        background: #333;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <h1 class="mb-5">ОФОРМЛЕНИЕ ЗАКАЗА</h1>
    
    <div class="row">
        <div class="col-lg-7">
            
            <div class="checkout-section">
                <h3 class="checkout-title">1. КОНТАКТНЫЕ ДАННЫЕ</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Имя</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->first_name ?? '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Фамилия</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->last_name ?? '' }}">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ auth()->user()->email ?? '' }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Телефон</label>
                    <input type="tel" class="form-control" value="{{ auth()->user()->phone ?? '' }}">
                </div>
            </div>
            
        
            <div class="checkout-section">
                <h3 class="checkout-title">2. АДРЕС ДОСТАВКИ</h3>
                
                <div class="form-group">
                    <label class="form-label">Город</label>
                    <input type="text" class="form-control" placeholder="Москва">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Улица, дом, квартира</label>
                    <input type="text" class="form-control" placeholder="ул. Примерная, д. 1, кв. 1">
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Индекс</label>
                            <input type="text" class="form-control" placeholder="101000">
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="checkout-section">
                <h3 class="checkout-title">3. СПОСОБ ДОСТАВКИ</h3>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="delivery" id="delivery1" checked>
                    <label class="form-check-label" for="delivery1">
                        <strong>Курьером по Москве</strong> - 500 ₽, 2-3 дня
                    </label>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="delivery" id="delivery2">
                    <label class="form-check-label" for="delivery2">
                        <strong>Самовывоз из бутика</strong> - бесплатно, сегодня
                    </label>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="delivery" id="delivery3">
                    <label class="form-check-label" for="delivery3">
                        <strong>Почта России</strong> - 350 ₽, 5-7 дней
                    </label>
                </div>
            </div>
            
            
            <div class="checkout-section">
                <h3 class="checkout-title">4. СПОСОБ ОПЛАТЫ</h3>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="payment" id="payment1" checked>
                    <label class="form-check-label" for="payment1">
                        <strong>Картой онлайн</strong>
                    </label>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="payment" id="payment2">
                    <label class="form-check-label" for="payment2">
                        <strong>Наличными при получении</strong>
                    </label>
                </div>
            </div>
            
           
            <div class="checkout-section">
                <h3 class="checkout-title">5. КОММЕНТАРИЙ К ЗАКАЗУ</h3>
                
                <div class="form-group">
                    <textarea class="form-control" rows="4" placeholder="Комментарий (необязательно)"></textarea>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5">
            <div class="order-summary">
                <h3 class="checkout-title">ВАШ ЗАКАЗ</h3>
                
                @if(isset($cartItems) && $cartItems->count() > 0)
                    @foreach($cartItems as $item)
                    <div class="order-item">
                        @if($item->product->mainImage)
                            <img src="{{ $item->product->mainImage->image_url }}" 
                                 class="order-item-image" 
                                 alt="{{ $item->product->name }}">
                        @else
                            <img src="https://via.placeholder.com/80x100/eee/666?text=CHAOS" 
                                 class="order-item-image" 
                                 alt="{{ $item->product->name }}">
                        @endif
                        
                        <div class="order-item-details">
                            <div class="order-item-name">{{ $item->product->name }}</div>
                            <div class="order-item-attr">
                                @if($item->selected_size) Размер: {{ $item->selected_size }} @endif
                                @if($item->selected_color) Цвет: {{ $item->selected_color }} @endif
                            </div>
                            <div class="order-item-attr">Кол-во: {{ $item->quantity }}</div>
                            <div class="order-item-price">
                                {{ number_format($item->product->price * $item->quantity, 0, '', ' ') }} RUB
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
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
                    
                    <button class="place-order-btn" onclick="placeOrder()">
                        ПОДТВЕРДИТЬ ЗАКАЗ
                    </button>
                    
                    <p class="text-muted small mt-3 text-center">
                        Нажимая кнопку, вы соглашаетесь с условиями оферты
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function placeOrder() {
       
        alert('Заказ оформлен! Мы свяжемся с вами для подтверждения.');
        window.location.href = '{{ route("home") }}';
    }
</script>
@endsection