@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Левое меню -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">ЛИЧНЫЙ КАБИНЕТ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('favorites.index') }}" class="text-dark d-block py-2 border-bottom">
                                <i class="fas fa-heart me-2"></i> Избранное
                                @if(auth()->user()->favorites()->count() > 0)
                                    <span class="badge bg-danger float-end">{{ auth()->user()->favorites()->count() }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('cart.index') }}" class="text-dark d-block py-2 border-bottom">
                                <i class="fas fa-shopping-bag me-2"></i> Корзина
                                @php
                                    $cartCount = auth()->user()->cartItems()->sum('quantity');
                                @endphp
                                @if($cartCount > 0)
                                    <span class="badge bg-danger float-end">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="mb-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link text-dark p-0 d-block py-2 w-100 text-start">
                                    <i class="fas fa-sign-out-alt me-2"></i> Выйти
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Основной контент -->
        <div class="col-md-9">
            <!-- Приветствие -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="card-title mb-0">Добро пожаловать, {{ auth()->user()->first_name }}!</h4>
                </div>
            </div>
            
            <!-- Информация о пользователе -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">Мои данные</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Имя:</strong>
                                <p class="mb-0">{{ auth()->user()->first_name }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Фамилия:</strong>
                                <p class="mb-0">{{ auth()->user()->last_name }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Email:</strong>
                                <p class="mb-0">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Телефон:</strong>
                                <p class="mb-0">{{ auth()->user()->phone }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Дата рождения:</strong>
                                <p class="mb-0">
                                    @php
                                        $birthDate = auth()->user()->birth_date;
                                    @endphp
                                    
                                    @if(!empty($birthDate) && $birthDate !== '0000-00-00' && $birthDate !== '0000-00-00 00:00:00')
                                        @if($birthDate instanceof \DateTime)
                                            {{ $birthDate->format('d.m.Y') }}
                                        @else
                                            {{ date('d.m.Y', strtotime($birthDate)) }}
                                        @endif
                                    @else
                                        Не указана
                                    @endif
                                </p>
                            </div>
                            <div class="mb-3">
                                <strong>Дата регистрации:</strong>
                                <p class="mb-0">{{ date('d.m.Y', strtotime(auth()->user()->created_at)) }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-outline-dark mt-3">Редактировать профиль</button>
                </div>
            </div>
            
            <!-- Последние заказы -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">Последние заказы</h5>
                </div>
                <div class="card-body">
                    @php
                        $orders = \App\Models\Order::where('user_id', auth()->id())
                            ->orderBy('created_at', 'desc')
                            ->take(3)
                            ->get();
                    @endphp
                    
                    @if($orders->count() > 0)
                        @foreach($orders as $order)
                        <div class="order-item border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Заказ #{{ $order->order_number }}</strong>
                                    <p class="text-muted mb-1">{{ date('d.m.Y', strtotime($order->created_at)) }}</p>
                                    <span class="badge bg-{{ $order->status == 'delivered' ? 'success' : 'warning' }}">
                                        {{ $order->status == 'delivered' ? 'Доставлен' : 'В обработке' }}
                                    </span>
                                </div>
                                <div class="text-end">
                                    <strong class="fs-5">{{ number_format($order->total_amount, 0, '', ' ') }} RUB</strong>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        <a href="#" class="btn btn-link text-dark p-0">Все заказы →</a>
                    @else
                        <p class="text-muted mb-0">У вас пока нет заказов</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-dark mt-3">Перейти в каталог</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 0;
    }
    
    .btn-dark {
        border-radius: 0;
        background: #000;
        border: 1px solid #000;
    }
    
    .btn-dark:hover {
        background: #333;
        border-color: #333;
    }
    
    .btn-outline-dark {
        border-radius: 0;
    }
    
    .badge {
        font-size: 11px;
        padding: 3px 6px;
    }
    
    .order-item:last-child {
        border-bottom: none !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }
</style>
@endsection