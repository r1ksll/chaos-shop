@extends('layouts.app')

@section('title', $product->name . ' - CHAOS')

@section('styles')
<style>
    .product-gallery {
        position: sticky;
        top: 100px;
    }
    
    .main-image {
        width: 100%;
        height: 600px;
        object-fit: cover;
        border: 1px solid #eee;
    }
    
    .thumbnail-images {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        overflow-x: auto;
        padding-bottom: 10px;
    }
    
    .thumbnail {
        width: 80px;
        height: 80px;
        object-fit: cover;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.3s;
        opacity: 0.7;
    }
    
    .thumbnail:hover,
    .thumbnail.active {
        border-color: #000;
        opacity: 1;
    }
    
    .product-title {
        font-size: 32px;
        font-weight: 300;
        margin-bottom: 10px;
    }
    
    .product-article {
        color: #999;
        font-size: 14px;
        margin-bottom: 20px;
    }
    
    .price-block {
        padding: 20px 0;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
        margin: 20px 0;
    }
    
    .current-price {
        font-size: 36px;
        font-weight: 700;
        color: #000;
    }
    
    .old-price {
        font-size: 24px;
        color: #999;
        text-decoration: line-through;
        margin-left: 15px;
    }
    
    .discount-badge {
        background: #dc3545;
        color: white;
        padding: 5px 10px;
        border-radius: 3px;
        font-size: 14px;
        margin-left: 15px;
    }
    
    .size-selector {
        margin: 25px 0;
    }
    
    .size-title {
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 10px;
    }
    
    .size-options {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .size-btn {
        min-width: 50px;
        height: 50px;
        border: 1px solid #ddd;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer !important; /* Принудительно делаем курсор указателем */
        transition: all 0.3s;
        font-weight: 500;
        padding: 0 10px;
        user-select: none; /* Запрещаем выделение текста */
    }
    
    .size-btn:hover,
    .size-btn.active {
        border-color: #000;
        background: #000;
        color: white;
    }
    
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 25px 0;
    }
    
    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .quantity-btn {
        width: 40px;
        height: 40px;
        border: 1px solid #ddd;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 18px;
        font-weight: bold;
        transition: all 0.3s;
    }
    
    .quantity-btn:hover {
        background: #f5f5f5;
        border-color: #999;
    }
    
    .quantity-input {
        width: 70px;
        text-align: center;
        border: 1px solid #ddd;
        padding: 10px;
        font-size: 16px;
    }
    
    .stock-info {
        color: #666;
        font-size: 14px;
        margin-left: 10px;
    }
    
    .action-buttons {
        display: flex;
        gap: 15px;
        margin: 30px 0;
    }
    
    .add-to-cart {
        flex: 2;
        background: #000;
        color: white;
        border: none;
        padding: 15px 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
        cursor: pointer;
        font-size: 16px;
    }
    
    .add-to-cart:hover {
        background: #333;
    }
    
    .add-to-favorite {
        flex: 1;
        background: white;
        border: 1px solid #ddd;
        padding: 15px;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .add-to-favorite:hover {
        border-color: #000;
    }
    
    .add-to-favorite.active {
        color: #dc3545;
        border-color: #dc3545;
    }
    
    .product-description {
        margin-top: 50px;
        padding: 30px;
        background: #f9f9f9;
    }
    
    .product-description h3 {
        margin-bottom: 20px;
        font-size: 24px;
        font-weight: 500;
    }
    
    .product-description p {
        line-height: 1.6;
        color: #666;
    }
    
    .delivery-info {
        margin-top: 20px;
        padding: 15px;
        background: #f5f5f5;
    }
    
    .delivery-info p {
        margin-bottom: 5px;
    }
    
    .delivery-info i {
        margin-right: 10px;
        color: #000;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Левая колонка с изображениями -->
        <div class="col-lg-6 mb-4">
            <div class="product-gallery">
                @php
                    $productImages = $product->productImages;
                    $hasImages = $productImages && $productImages->count() > 0;
                    
                    if ($hasImages) {
                        $mainImage = $productImages->firstWhere('is_main', true) ?? $productImages->first();
                        $mainImageUrl = $mainImage->image_url ?? 'https://via.placeholder.com/600x800/000000/FFFFFF?text=' . urlencode($product->name);
                    } else {
                        $mainImageUrl = !empty($product->images) ? asset($product->images) : 'https://via.placeholder.com/600x800/000000/FFFFFF?text=' . urlencode($product->name);
                    }
                @endphp
                
                <img src="{{ $mainImageUrl }}" 
                     class="main-image w-100" 
                     alt="{{ $product->name }}"
                     id="mainImage"
                     onerror="this.src='https://via.placeholder.com/600x800/000000/FFFFFF?text=CHAOS'">
                
                @if($hasImages && $productImages->count() > 1)
                <div class="thumbnail-images">
                    @foreach($productImages as $image)
                        @if($image->image_url != $mainImageUrl)
                        <img src="{{ $image->image_url }}" 
                             class="thumbnail"
                             alt="Thumbnail"
                             onclick="document.getElementById('mainImage').src = this.src;
                                      document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
                                      this.classList.add('active');"
                             onerror="this.style.display='none'">
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        
        <!-- Правая колонка с информацией -->
        <div class="col-lg-6">
            <h1 class="product-title">{{ $product->name }}</h1>
            <p class="product-article">Артикул: {{ $product->article }}</p>
            
            <div class="price-block">
                @php
                    $hasDiscount = $product->old_price && $product->old_price > 0 && $product->old_price > $product->price;
                @endphp
                
                <span class="current-price">{{ number_format($product->price, 0, '', ' ') }} ₽</span>
                
                @if($hasDiscount)
                    <span class="old-price">{{ number_format($product->old_price, 0, '', ' ') }} ₽</span>
                    <span class="discount-badge">
                        -{{ round((($product->old_price - $product->price) / $product->old_price) * 100) }}%
                    </span>
                @endif
            </div>
            
            <form action="{{ route('cart.add', $product->id) }}" method="POST" id="addToCartForm">
                @csrf
                
                <!-- Выбор размера -->
                @php
                    $sizesArray = [];
                    if (!empty($product->sizes)) {
                        if (is_string($product->sizes)) {
                            $sizesArray = array_map('trim', explode(',', $product->sizes));
                        } elseif (is_array($product->sizes)) {
                            $sizesArray = $product->sizes;
                        }
                    }
                @endphp
                
                @if(!empty($sizesArray))
                <div class="size-selector">
                    <h5 class="size-title">Выберите размер:</h5>
                    <div class="size-options">
                        @foreach($sizesArray as $size)
                            @if(!empty($size))
                            <button type="button" class="size-btn" onclick="selectSize(this, '{{ $size }}')">{{ $size }}</button>
                            @endif
                        @endforeach
                    </div>
                    <input type="hidden" name="size" id="selectedSize" value="">
                </div>
                @endif
                
                <!-- Выбор количества -->
                <div class="quantity-selector">
                    <h5 class="mb-0">Количество:</h5>
                    <div class="quantity-controls">
                        <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">−</button>
                        <input type="number" name="quantity" id="quantity" value="1" 
                               min="1" max="{{ $product->stock ?? 10 }}" class="quantity-input" readonly>
                        <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                    </div>
                    <span class="stock-info">В наличии: {{ $product->stock ?? 10 }} шт.</span>
                </div>
                
                <!-- Кнопки действий -->
                <div class="action-buttons">
                    <button type="submit" class="add-to-cart">
                        <i class="fas fa-shopping-cart me-2"></i>ДОБАВИТЬ В КОРЗИНУ
                    </button>
                    
                    <button type="button" class="add-to-favorite {{ isset($product->is_favorite) && $product->is_favorite ? 'active' : '' }}" 
                            onclick="toggleFavorite({{ $product->id }}, this)">
                        <i class="fa{{ isset($product->is_favorite) && $product->is_favorite ? 's' : 'r' }} fa-heart"></i>
                    </button>
                </div>
            </form>
            
          
        </div>
    </div>
    
    <!-- Описание товара -->
    <div class="product-description">
        <h3>ОПИСАНИЕ ТОВАРА</h3>
        <p>{{ $product->description }}</p>
        
        @if($product->material)
        <p><strong>Материал:</strong> {{ $product->material }}</p>
        @endif
        
        @if($product->care_instructions)
        <p><strong>Уход:</strong> {{ $product->care_instructions }}</p>
        @endif
    </div>
    
    @if($product->size_chart)
    <div class="mt-5">
        <h3>ТАБЛИЦА РАЗМЕРОВ</h3>
        <div class="table-responsive">
            {!! $product->size_chart !!}
        </div>
    </div>
    @endif
</div>


@endsection

@push('scripts')
<script>
    let selectedSize = '';
    
    
    window.selectSize = function(element, size) {
       
        document.querySelectorAll('.size-btn').forEach(btn => btn.classList.remove('active'));
        
        // Добавляем активный класс выбранной кнопке
        element.classList.add('active');
        
        // Сохраняем выбранный размер
        selectedSize = size;
        
        // Записываем в скрытое поле
        document.getElementById('selectedSize').value = size;
        
        console.log('Выбран размер:', size);
    };
    
   
    window.changeQuantity = function(change) {
        const input = document.getElementById('quantity');
        let value = parseInt(input.value) + change;
        const min = parseInt(input.min);
        const max = parseInt(input.max);
        
        if (value < min) value = min;
        if (value > max) value = max;
        
        input.value = value;
        console.log('Количество:', value);
    };
    
    
    window.toggleFavorite = function(productId, btn) {
        @auth
            fetch('/favorites', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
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
            .catch(error => console.error('Ошибка:', error));
        @else
            window.location.href = '{{ route("login") }}';
        @endauth
    };
    
    
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('addToCartForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                @if(!empty($sizesArray))
                if (!selectedSize) {
                    e.preventDefault();
                    alert('Пожалуйста, выберите размер');
                    return false;
                }
                @endif
            });
        }
    });
</script>
@endpush