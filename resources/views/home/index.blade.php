@extends('layouts.app')

@section('content')
   
    <section class="mb-5">
        <div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @php
                    $sliders = \App\Models\Slider::active()->ordered()->get();
                @endphp
                
                @if($sliders->count() > 0)
                    @foreach($sliders as $key => $slider)
                        <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                            <img src="{{ $slider->image_url }}" 
                                 class="d-block w-100" 
                                 alt="{{ $slider->title }}"
                                 style="height: 600px; object-fit: cover;">
                        </div>
                    @endforeach
                @else
                    <div class="carousel-item active">
                        <img src="https://via.placeholder.com/1200x600/000/fff?text=CHAOS+Collection" 
                             class="d-block w-100" 
                             alt="CHAOS Collection"
                             style="height: 600px; object-fit: cover;">
                    </div>
                @endif
            </div>
            
            @if($sliders->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            @endif
        </div>
    </section>

   
    <section class="mb-5">
        <div class="container">
            <h3 class="text-center mb-4">Популярные товары</h3>
            
            @php
                $products = \App\Models\Product::where('is_active', 1)
                    ->orderBy('id')
                    ->take(4)
                    ->get();
            @endphp
            
            <div class="row">
                @if($products->count() > 0)
                    @foreach($products as $product)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 border-0 shadow-sm">
                                <a href="/product/{{ $product->id }}" class="text-decoration-none text-dark">
                                    <div class="position-relative overflow-hidden" style="height: 300px;">
                                        @php
                                            $image = \App\Models\ProductImage::where('product_id', $product->id)->first();
                                        @endphp
                                        
                                        @if($image)
                                            @php
                                                $imgModel = new \App\Models\ProductImage();
                                                $imgModel->image_path = $image->image_path;
                                                $imageUrl = $imgModel->image_url;
                                            @endphp
                                            
                                            <img src="{{ $imageUrl }}" 
                                                 class="w-100 h-100" 
                                                 alt="{{ $product->name }}"
                                                 style="object-fit: cover;"
                                                 onerror="this.src='https://via.placeholder.com/300x300/ccc/999?text=CHAOS'">
                                        @else
                                            <img src="https://via.placeholder.com/300x300/ccc/999?text=CHAOS" 
                                                 class="w-100 h-100" 
                                                 alt="No image"
                                                 style="object-fit: cover;">
                                        @endif
                                        
                                        @php
                                            
                                            $oldPrice = $product->getAttribute('old_price');
                                            $price = $product->getAttribute('price');
                                            $hasDiscount = !empty($oldPrice) && $oldPrice > 0 && $oldPrice > $price;
                                        @endphp
                                        
                                        @if($hasDiscount)
                                            @php
                                                $discount = round((($oldPrice - $price) / $oldPrice) * 100);
                                            @endphp
                                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                                                -{{ $discount }}%
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="card-body">
                                        <h6 class="card-title mb-2">
                                            {{ \Illuminate\Support\Str::limit($product->name, 40) }}
                                        </h6>
                                        <div class="d-flex align-items-center">
                                            @php
                                                
                                                $oldPrice = $product->getAttribute('old_price');
                                                $price = $product->getAttribute('price');
                                                $hasDiscount = !empty($oldPrice) && $oldPrice > 0 && $oldPrice > $price;
                                            @endphp
                                            
                                            @if($hasDiscount)
                                                <span class="text-muted text-decoration-line-through me-2">
                                                    {{ number_format($oldPrice, 0, '', ' ') }} RUB
                                                </span>
                                            @endif
                                            <span class="fw-bold">
                                                {{ number_format($price, 0, '', ' ') }} RUB
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center py-5">
                        <h4>Товаров пока нет</h4>
                        <p class="text-muted">Добавьте товары через phpMyAdmin</p>
                        <p class="small text-muted">
                            SQL: INSERT INTO products (name, price, is_active, is_popular) VALUES <br>
                            ('Бомбер', 49900, 1, 1), ('Джинсы', 28900, 1, 1), ...
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    
    <section class="py-5 bg-light" style="margin-bottom: 80px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-3">РАССЫЛКА</h2>
                    <p class="text-muted mb-0">
                        Новости о новинках, специальные предложения, 
                        а также идеи для стайлинга и инсайты от дизайн-команды CHAOS.
                    </p>
                </div>
                <div class="col-lg-6">
                    <form action="/newsletter/subscribe" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="email" 
                                   name="email" 
                                   class="form-control rounded-0 py-3" 
                                   placeholder="Введите свой e-mail" 
                                   required
                                   style="border: 1px solid #000;">
                            <button class="btn btn-dark rounded-0 px-4" type="submit">
                                ПОДПИСАТЬСЯ
                            </button>
                        </div>
                        <p class="small text-muted mt-2">
                            Нажав на «Подписаться», вы соглашаетесь с политикой конфиденциальности.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection