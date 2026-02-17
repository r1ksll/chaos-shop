@extends('layouts.app')

@section('title', $category->name . ' - CHAOS')

@section('styles')
<style>
    .category-header {
        padding: 40px 0 20px;
        border-bottom: 1px solid #eee;
        margin-bottom: 40px;
    }
    
    .category-title {
        font-size: 32px;
        font-weight: 300;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
    
    .category-description {
        color: #666;
        font-size: 16px;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .subcategories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    
    .subcategory-item {
        text-align: center;
        padding: 25px 15px;
        border: 1px solid #eee;
        text-decoration: none;
        color: #333;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .subcategory-item:hover {
        border-color: #000;
        transform: translateY(-5px);
    }
    
    .subcategory-icon {
        font-size: 28px;
        margin-bottom: 15px;
        color: #666;
    }
    
    .subcategory-name {
        font-size: 16px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }
    
    .subcategory-count {
        font-size: 12px;
        color: #999;
    }
    
    .filter-sidebar {
        position: sticky;
        top: 20px;
    }
    
    .filter-section {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    
    .filter-title {
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .filter-options {
        max-height: 200px;
        overflow-y: auto;
    }
    
    .filter-option {
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }
    
    .filter-option input[type="checkbox"],
    .filter-option input[type="radio"] {
        margin-right: 10px;
    }
    
    .filter-option label {
        cursor: pointer;
        font-size: 14px;
        flex: 1;
    }
    
    .filter-count {
        color: #999;
        font-size: 12px;
    }
    
    .sorting-bar {
        background: #f8f9fa;
        padding: 15px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .product-count {
        font-size: 14px;
        color: #666;
    }
    
    .sort-select {
        border: 1px solid #ddd;
        padding: 8px 15px;
        background: white;
        font-size: 14px;
        min-width: 200px;
    }
    
    .pagination-container {
        margin-top: 50px;
        padding-top: 30px;
        border-top: 1px solid #eee;
    }
    
    .pagination {
        justify-content: center;
    }
    
    .page-link {
        color: #333;
        border: 1px solid #eee;
        padding: 10px 15px;
        margin: 0 5px;
    }
    
    .page-link:hover {
        background-color: #000;
        color: white;
        border-color: #000;
    }
    
    .page-item.active .page-link {
        background-color: #000;
        border-color: #000;
    }
    
    @media (max-width: 768px) {
        .category-title {
            font-size: 24px;
        }
        
        .subcategories-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .sorting-bar {
            flex-direction: column;
            gap: 15px;
        }
    }
    
    /* Дополнительные стили */
    .product-card {
        border: 1px solid #eee;
        transition: all 0.3s;
        margin-bottom: 20px;
        position: relative;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .product-image-container {
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }
    
    .product-image {
        width: 100%;
        height: 350px;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .product-card:hover .product-image {
        transform: scale(1.05);
    }
    
    .favorite-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        color: #999;
        font-size: 20px;
        transition: all 0.3s;
    }
    
    .favorite-btn:hover {
        background: white;
        color: #666;
        transform: scale(1.1);
    }
    
    .favorite-btn.active {
        color: #dc3545;
    }
    
    .price-current {
        font-weight: 700;
        font-size: 18px;
        color: #000;
    }
    
    .price-old {
        text-decoration: line-through;
        color: #999;
        font-size: 14px;
        margin-left: 8px;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="category-header">
        <div class="container">
            <h1 class="category-title text-center">{{ $category->name }}</h1>
            @if($category->description)
                <p class="category-description text-center">{{ $category->description }}</p>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Боковая панель с категориями -->
        @if($category->hasChildren())
        <div class="col-lg-3 col-md-4">
            <div class="filter-section">
                <h3 class="filter-title">КАТЕГОРИИ</h3>
                <div class="filter-options">
                    <!-- Ссылка на все товары категории -->
                    <a href="{{ route('categories.show', $category->slug) }}" 
                       class="d-block py-2 text-decoration-none text-dark border-bottom">
                        Все товары
                        <span class="float-end text-muted small">
                            ({{ $category->products()->count() }})
                        </span>
                    </a>
                    
                    <!-- Подкатегории -->
                    @foreach($category->children as $subcategory)
                    <a href="{{ route('category.subcategory', [$category->slug, $subcategory->slug]) }}" 
                       class="d-block py-2 text-decoration-none text-dark border-bottom">
                        {{ $subcategory->name }}
                        <span class="float-end text-muted small">
                            ({{ $subcategory->products()->count() }})
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-9 col-md-8">
        @else
        <div class="col-12">
        @endif
        
            <!-- Панель сортировки -->
            <div class="sorting-bar">
                <div class="product-count">
                    Найдено {{ $products->total() }} товаров
                </div>
                <div>
                    <select class="sort-select">
                        <option value="newest">Сначала новинки</option>
                        <option value="price-low">По возрастанию цены</option>
                        <option value="price-high">По убыванию цены</option>
                        <option value="popular">Популярные</option>
                    </select>
                </div>
            </div>

            <!-- Сетка товаров -->
            <div class="row">
                @forelse($products as $product)
                <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                    <div class="product-card">
                        <div class="product-image-container position-relative" onclick="window.location='{{ route('products.show', $product->id) }}'">
                            @if($product->mainImage)
                                <img src="{{ $product->mainImage->image_url }}" 
                                     class="product-image w-100" 
                                     alt="{{ $product->name }}">
                            @else
                                <img src="https://via.placeholder.com/400x500/eee/666?text=CHAOS" 
                                     class="product-image w-100" 
                                     alt="{{ $product->name }}">
                            @endif
                            
                            @if($product->is_new)
                                <span class="badge bg-dark position-absolute top-0 start-0 m-2">NEW</span>
                            @endif
                            
                            @php
                                $oldPrice = $product->getAttribute('old_price');
                                $price = $product->getAttribute('price');
                                $hasDiscount = !empty($oldPrice) && $oldPrice > 0 && $oldPrice > $price;
                            @endphp
                            
                            @if($hasDiscount)
                                @php
                                    $discountPercent = round((($oldPrice - $price) / $oldPrice) * 100);
                                @endphp
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2" style="margin-top: 40px !important;">
                                    -{{ $discountPercent }}%
                                </span>
                            @endif
                            
                            <button class="favorite-btn @auth @if(isset($product->is_favorite) && $product->is_favorite) active @endif @endauth" 
                                    onclick="toggleFavorite(event, {{ $product->id }}, this)"
                                    data-product-id="{{ $product->id }}">
                                <i class="fa{{ auth()->check() && isset($product->is_favorite) && $product->is_favorite ? 's' : 'r' }} fa-heart"></i>
                            </button>
                        </div>
                        
                        <div class="p-3">
                            <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark">
                                <h5 class="product-name mb-1" style="font-size: 14px; height: 40px; overflow: hidden;">
                                    {{ $product->name }}
                                </h5>
                                <p class="text-muted small mb-2" style="font-size: 11px;">
                                    Арт. {{ $product->article }}
                                </p>
                            </a>
                            
                            <div class="price mb-2">
                                @php
                                    $price = $product->getAttribute('price');
                                    $oldPrice = $product->getAttribute('old_price');
                                @endphp
                                <span class="price-current">{{ number_format($price, 0, '', ' ') }} RUB</span>
                                @if($oldPrice && $oldPrice > $price)
                                    <span class="price-old">{{ number_format($oldPrice, 0, '', ' ') }} RUB</span>
                                @endif
                            </div>
                            
                            <a href="{{ route('products.show', $product->id) }}" 
                               class="btn btn-outline-dark w-100">
                                ПОДРОБНЕЕ
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <h4>В этой категории пока нет товаров</h4>
                    <p class="text-muted">Попробуйте выбрать другую категорию</p>
                    <a href="{{ route('home') }}" class="btn btn-dark mt-3">На главную</a>
                </div>
                @endforelse
            </div>

            <!-- Пагинация -->
            @if($products->hasPages())
            <div class="pagination-container">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleFavorite(event, productId, btn) {
        event.preventDefault();
        event.stopPropagation();
        
        @auth
            fetch('/favorites', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const icon = btn.querySelector('i');
                    if (data.action === 'added') {
                        btn.classList.add('active');
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        btn.classList.remove('active');
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                }
            })
            .catch(error => console.error('Error:', error));
        @else
            window.location.href = '{{ route("login") }}';
        @endauth
    }

    $(document).ready(function() {
        $('.filter-option input').on('change', function() {
            console.log('Фильтр изменен');
        });
        
        $('.sort-select').on('change', function() {
            const sort = $(this).val();
            console.log('Сортировка:', sort);
        });
    });
</script>
@endsection