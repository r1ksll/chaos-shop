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
        height: 500px;
        object-fit: cover;
        border: 1px solid #eee;
    }
    
    .thumbnail-images {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        overflow-x: auto;
    }
    
    .thumbnail {
        width: 70px;
        height: 70px;
        object-fit: cover;
        cursor: pointer;
        border: 2px solid transparent;
        opacity: 0.7;
    }
    
    .thumbnail:hover,
    .thumbnail.active {
        border-color: #000;
        opacity: 1;
    }
    
    .product-title {
        font-size: 28px;
        font-weight: 300;
        margin-bottom: 10px;
    }
    
    .price-block {
        padding: 20px 0;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
        margin: 20px 0;
    }
    
    .current-price {
        font-size: 32px;
        font-weight: 700;
    }
    
    .old-price {
        font-size: 20px;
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
    
    .size-options {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin: 15px 0;
    }
    
    .size-btn {
        min-width: 50px;
        height: 50px;
        border: 1px solid #ddd;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .size-btn:hover,
    .size-btn.active {
        border-color: #000;
        background: #000;
        color: white;
    }
    
    .quantity-control {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 20px 0;
    }
    
    .quantity-btn {
        width: 40px;
        height: 40px;
        border: 1px solid #ddd;
        background: white;
        cursor: pointer;
        font-size: 18px;
        transition: all 0.3s;
    }
    
    .quantity-btn:hover {
        background: #f5f5f5;
    }
    
    .quantity-input {
        width: 60px;
        text-align: center;
        border: 1px solid #ddd;
        padding: 8px;
    }
    
    .action-buttons {
        display: flex;
        gap: 15px;
        margin: 25px 0;
    }
    
    .add-to-cart {
        flex: 2;
        background: #000;
        color: white;
        border: none;
        padding: 15px;
        font-weight: 600;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .add-to-cart:hover {
        background: #333;
    }
    
    .add-to-favorite {
        flex: 1;
        background: white;
        border: 1px solid #ddd;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .add-to-favorite:hover {
        border-color: #000;
    }
    
    .add-to-favorite.active {
        color: #dc3545;
        border-color: #dc3545;
    }
    
    .product-description {
        margin-top: 40px;
        padding: 30px;
        background: #f9f9f9;
    }
    
    .product-description h3 {
        margin-bottom: 20px;
        font-size: 24px;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="product-gallery">
                @php
                    $imageUrl = 'https://via.placeholder.com/600x500/000000/FFFFFF?text=' . urlencode($product->name);
                    $hasImages = false;
                    $imagesList = [];
                    
                    // Проверяем наличие изображений
                    if ($product->images) {
                        if (is_object($product->images) && method_exists($product->images, 'count')) {
                            $hasImages = $product->images->count() > 0;
                            if ($hasImages) {
                                $firstImage = $product->images->first();
                                if ($firstImage && !empty($firstImage->image_url)) {
                                    $imageUrl = $firstImage->image_url;
                                }
                                $imagesList = $product->images;
                            }
                        } elseif (is_string($product->images) && !empty($product->images)) {
                            $imageUrl = $product->images;
                            $hasImages = true;
                        }
                    }
                @endphp
                
                <img src="{{ $imageUrl }}" 
                     class="main-image w-100" 
                     alt="{{ $product->name }}"
                     id="mainImage"
                     onerror="this.src='https://via.placeholder.com/600x500/000000/FFFFFF?text=CHAOS'">
                
                @if($hasImages && count($imagesList) > 1)
                <div class="thumbnail-images">
                    @foreach($imagesList as $image)
                        @php
                            $thumbUrl = '';
                            if (is_object($image) && !empty($image->image_url)) {
                                $thumbUrl = $image->image_url;
                            } elseif (is_array($image) && !empty($image['image_url'])) {
                                $thumbUrl = $image['image_url'];
                            }
                        @endphp
                        
                        @if(!empty($thumbUrl) && $thumbUrl != $imageUrl)
                        <img src="{{ $thumbUrl }}" 
                             class="thumbnail"
                             alt="Thumbnail"
                             onclick="document.getElementById('mainImage').src = this.src"
                             onerror="this.style.display='none'">
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        
        <div class="col-md-6">
            <h1 class="product-title">{{ $product->name }}</h1>
            <p class="text-muted">Арт. {{ $product->article }}</p>
            
            <div class="price-block">
                <span class="current-price">{{ number_format($product->price, 0, '', ' ') }} ₽</span>
                
                @if($product->old_price && $product->old_price > $product->price)
                    <span class="old-price">{{ number_format($product->old_price, 0, '', ' ') }} ₽</span>
                    <span class="discount-badge">
                        -{{ round((($product->old_price - $product->price) / $product->old_price) * 100) }}%
                    </span>
                @endif
            </div>
            
            <form action="{{ route('cart.add', $product->id) }}" method="POST" id="cartForm">
                @csrf
                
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
                <div class="mb-3">
                    <h5>Размер:</h5>
                    <div class="size-options">
                        @foreach($sizesArray as $size)
                            @if(!empty($size))
                            <div class="size-btn" onclick="selectSize(this, '{{ $size }}')">{{ $size }}</div>
                            @endif
                        @endforeach
                    </div>
                    <input type="hidden" name="size" id="selectedSize">
                </div>
                @endif
                
                <div class="quantity-control">
                    <h5 class="mb-0 me-3">Количество:</h5>
                    <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock ?? 10 }}" class="quantity-input" readonly>
                    <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" class="add-to-cart">
                        <i class="fas fa-shopping-cart me-2"></i>В КОРЗИНУ
                    </button>
                    
                    <button type="button" class="add-to-favorite" onclick="toggleFavorite({{ $product->id }}, this)">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="product-description">
        <h3>Описание</h3>
        <p>{{ $product->description }}</p>
        @if($product->material)
        <p><strong>Материал:</strong> {{ $product->material }}</p>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function selectSize(element, size) {
        document.querySelectorAll('.size-btn').forEach(btn => btn.classList.remove('active'));
        element.classList.add('active');
        document.getElementById('selectedSize').value = size;
    }
    
    function changeQuantity(change) {
        const input = document.getElementById('quantity');
        let value = parseInt(input.value) + change;
        if (value < 1) value = 1;
        const max = parseInt(input.max) || 10;
        if (value > max) value = max;
        input.value = value;
    }
    
    function toggleFavorite(productId, btn) {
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
            .catch(error => console.error('Error:', error));
        @else
            window.location.href = '{{ route("login") }}';
        @endauth
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('cartForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                @if(!empty($sizesArray))
                const size = document.getElementById('selectedSize').value;
                if (!size) {
                    e.preventDefault();
                    alert('Выберите размер');
                    return false;
                }
                @endif
            });
        }
    });
</script>
@endpush