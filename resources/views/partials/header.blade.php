<header class="header-fixed">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            
            <div class="d-flex align-items-center">
                <a href="/" class="logo-chaos me-4">CHAOS</a>
                
                <div class="d-none d-lg-block">
                    <div class="dropdown">
                        <a href="#" class="nav-btn dropdown-toggle" id="clothingDropdown" data-bs-toggle="dropdown">
                            ОДЕЖДА
                        </a>
                        <div class="dropdown-menu" aria-labelledby="clothingDropdown">
                            <a class="dropdown-item" href="/category/mens-clothing">Мужская одежда</a>
                            <a class="dropdown-item" href="/category/womens-clothing">Женская одежда</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="d-none d-lg-flex align-items-center">
                    
                    {{-- СПЕЦИАЛЬНАЯ КНОПКА ДЛЯ АДМИНА --}}
                    @auth
                        @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-dark me-2" style="border-radius: 4px; padding: 6px 12px; font-size: 13px; text-transform: uppercase; font-weight: 500;">
                            <i class="fas fa-cog me-1"></i> АДМИН ПАНЕЛЬ
                        </a>
                        @endif
                    @endauth
                    
                    @auth
                        <div class="dropdown">
                            <a href="#" class="nav-btn dropdown-toggle" id="accountDropdown" data-bs-toggle="dropdown">
                                {{ auth()->user()->first_name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                                <a class="dropdown-item" href="{{ route('account') }}">Мой профиль</a>
                                <a class="dropdown-item" href="{{ route('favorites.index') }}">Избранное</a>
                                <a class="dropdown-item" href="{{ route('cart.index') }}">Корзина</a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Выйти</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="nav-btn" style="color: #000 !important;">ВОЙТИ</a>
                    @endauth
                    
                    @auth
                        <a href="/favorites" class="nav-btn position-relative">
                            ИЗБРАННОЕ
                            @php
                                $favoritesCount = auth()->user()->favorites()->count();
                            @endphp
                            @if($favoritesCount > 0)
                                <span class="nav-badge badge bg-danger rounded-circle">
                                    {{ $favoritesCount }}
                                </span>
                            @endif
                        </a>
                    @else
                        <a href="/login" class="nav-btn" style="color: #000 !important;">ИЗБРАННОЕ</a>
                    @endauth
                    
                    @auth
                        <a href="/cart" class="nav-btn position-relative">
                            КОРЗИНА
                            @php
                                $cartCount = auth()->user()->cartItems()->sum('quantity');
                            @endphp
                            @if($cartCount > 0)
                                <span class="nav-badge badge bg-danger rounded-circle">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    @else
                        <a href="/login" class="nav-btn" style="color: #000 !important;">КОРЗИНА</a>
                    @endauth
                </div>
                
                <div class="d-block d-lg-none">
                    <button class="btn border-0 p-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title">CHAOS</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        
        <div class="mb-4">
            <h6 class="mb-3">ОДЕЖДА</h6>
            <a href="/category/mens-clothing" class="d-block py-2 text-decoration-none text-dark">
                <i class="fas fa-tshirt me-2"></i> Мужская одежда
            </a>
            <a href="/category/womens-clothing" class="d-block py-2 text-decoration-none text-dark">
                <i class="fas fa-tshirt me-2"></i> Женская одежда
            </a>
        </div>
        
        {{-- СПЕЦИАЛЬНЫЙ БЛОК ДЛЯ АДМИНА В МОБИЛЬНОМ МЕНЮ --}}
        @auth
            @if(auth()->user()->is_admin)
            <div class="mb-3 p-3" style="background: #000; border-radius: 8px;">
                <a href="{{ route('admin.dashboard') }}" class="d-block text-decoration-none text-white">
                    <i class="fas fa-cog me-2"></i> <strong>АДМИН-ПАНЕЛЬ</strong>
                </a>
            </div>
            @endif
        @endauth
        
        @auth
            <a href="/account" class="d-block py-2 text-decoration-none text-dark">
                <i class="fas fa-user me-2"></i> АККАУНТ
            </a>
            <a href="/favorites" class="d-block py-2 text-decoration-none text-dark">
                <i class="fas fa-heart me-2"></i> ИЗБРАННОЕ
                @php
                    $favoritesCount = auth()->user()->favorites()->count();
                @endphp
                @if($favoritesCount > 0)
                    <span class="badge bg-danger rounded-pill float-end">{{ $favoritesCount }}</span>
                @endif
            </a>
            <a href="/cart" class="d-block py-2 text-decoration-none text-dark">
                <i class="fas fa-shopping-bag me-2"></i> КОРЗИНА
                @php
                    $cartCount = auth()->user()->cartItems()->sum('quantity');
                @endphp
                @if($cartCount > 0)
                    <span class="badge bg-danger rounded-pill float-end">{{ $cartCount }}</span>
                @endif
            </a>
        @else
            <a href="/login" class="d-block py-2 text-decoration-none text-dark">
                <i class="fas fa-user me-2"></i> ВОЙТИ
            </a>
            <a href="/login" class="d-block py-2 text-decoration-none text-dark">
                <i class="fas fa-heart me-2"></i> ИЗБРАННОЕ
            </a>
            <a href="/login" class="d-block py-2 text-decoration-none text-dark">
                <i class="fas fa-shopping-bag me-2"></i> КОРЗИНА
            </a>
        @endauth
    </div>
</div>

<style>
    .nav-btn {
        color: #000 !important; 
        text-decoration: none !important; 
        font-size: 14px;
        padding: 8px 12px;
        margin-left: 5px;
        white-space: nowrap;
        background: none !important; 
        border: none !important; 
        cursor: pointer;
    }
    
    .nav-btn:hover {
        opacity: 0.7 !important; 
        color: #000 !important; 
    }
    
    .nav-btn:active,
    .nav-btn:focus {
        color: #000 !important; 
        outline: none !important; 
        box-shadow: none !important; 
    }
    
    .offcanvas-body a {
        color: #000 !important;
    }
    
    .offcanvas-body a:hover {
        color: #333 !important;
    }
    
    .nav-badge {
        font-size: 10px;
        padding: 2px 5px;
        position: absolute;
        top: -5px;
        right: -5px;
    }
    
    .dropdown-menu {
        border-radius: 0;
        border: 1px solid #ddd;
    }
    
    .dropdown-item {
        color: #000 !important;
    }
    
    .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #000 !important;
    }
</style>