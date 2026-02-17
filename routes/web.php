<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;

// Главная страница
Route::get('/', function () {
    return view('home.index');
})->name('home');

// Страница магазина (каталог)
Route::get('/shop', function () {
    $products = \App\Models\Product::where('is_active', true)
        ->with('mainImage')
        ->paginate(12);
    return view('shop.index', compact('products'));
})->name('shop.index');

// Страница категории
Route::get('/category/{slug}', function ($slug) {
    $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
    
    if ($category->hasChildren()) {
        $categoryIds = $category->children()->pluck('id')->toArray();
        $categoryIds[] = $category->id; 
        
        $products = \App\Models\Product::whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->paginate(12);
    } else {
        $products = $category->products()->where('is_active', true)->paginate(12);
    }
    
    return view('categories.show', compact('category', 'products'));
})->name('categories.show');

// Страница подкатегории
Route::get('/category/{parent_slug}/{sub_slug}', function ($parent_slug, $sub_slug) {
    $parentCategory = \App\Models\Category::where('slug', $parent_slug)->firstOrFail();
    $subcategory = \App\Models\Category::where('slug', $sub_slug)
        ->where('parent_id', $parentCategory->id)
        ->firstOrFail();
    
    $products = $subcategory->products()->where('is_active', true)->paginate(12);
    
    return view('categories.subcategory', compact('parentCategory', 'subcategory', 'products'));
})->name('category.subcategory');

// Страница товара
Route::get('/product/{id}', function ($id) {
    $product = \App\Models\Product::with('images', 'category')
        ->where('is_active', true)
        ->findOrFail($id);
    
    // Увеличиваем счетчик просмотров
    $product->increment('views');
    
    return view('products.show', compact('product'));
})->name('products.show');

// Поиск
Route::get('/search', function () {
    $query = request('q');
    $products = [];
    
    if ($query) {
        $products = \App\Models\Product::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('article', 'like', "%{$query}%");
            })
            ->with('mainImage')
            ->paginate(12);
    }
    
    return view('search', compact('products', 'query'));
})->name('search');

// Тестовая страница
Route::get('/test', function () {
    echo "<h1>Chaos Shop - Тест системы</h1>";
    
    try {
        DB::connection()->getPdo();
        echo "<p>База данных подключена</p>";
        
        $tables = DB::select('SHOW TABLES');
        $tableNames = array_map(function($table) {
            $key = 'Tables_in_chaos_shop';
            return $table->$key;
        }, $tables);
        
        echo "<p>Таблиц в базе: " . count($tables) . "</p>";
        echo "<ul>";
        foreach ($tableNames as $table) {
            echo "<li>{$table}</li>";
        }
        echo "</ul>";
        
        if (Schema::hasTable('sessions')) {
            $sessionCount = DB::table('sessions')->count();
            echo "<p>Таблица sessions существует (записей: {$sessionCount})</p>";
        } else {
            echo "<p>Таблица sessions отсутствует</p>";
        }
        
    } catch (Exception $e) {
        echo "<p>Ошибка БД: " . $e->getMessage() . "</p>";
    }
});

// Вход
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $credentials = request()->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    
    if (Auth::attempt($credentials, request('remember'))) {
        request()->session()->regenerate();
        return redirect()->intended('/')->with('success', 'Вы успешно вошли в систему!');
    }
    
    return back()->withErrors([
        'email' => 'Неверный email или пароль.',
    ])->onlyInput('email');
});

// Регистрация
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function () {
    $data = request()->validate([
        'name' => 'required|string|max:255|unique:users',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'required|string|max:20|unique:users',
        'first_name' => 'required|string|max:100',
        'last_name' => 'required|string|max:100',
        'birth_date' => 'nullable|date',
        'password' => 'required|string|min:8|confirmed',
        'privacy_policy' => 'accepted',
    ]);
    
    $user = \App\Models\User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'first_name' => $data['first_name'],
        'last_name' => $data['last_name'],
        'birth_date' => $data['birth_date'] ?? null,
        'password' => bcrypt($data['password']),
    ]);
    
    Auth::login($user);
    
    return redirect('/')->with('success', 'Регистрация успешна! Добро пожаловать в CHAOS!');
});

// Выход
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/')->with('success', 'Вы успешно вышли из системы.');
})->name('logout');

// ==============================================
// ЗАЩИЩЕННЫЕ РОУТЫ (ТРЕБУЮТ АВТОРИЗАЦИИ)
// ==============================================

Route::middleware(['auth'])->group(function () {
    
    // Избранное
    Route::get('/favorites', function () {
        $favorites = \App\Models\Favorite::with('product.mainImage')
            ->where('user_id', auth()->id())
            ->get();
        return view('favorites.index', compact('favorites'));
    })->name('favorites.index');
    
    // Корзина
    Route::get('/cart', function () {
        $cartItems = \App\Models\CartItem::with('product.mainImage')
            ->where('user_id', auth()->id())
            ->get();
        return view('cart.index', compact('cartItems'));
    })->name('cart.index');
    
    // Добавить в корзину
    Route::post('/cart/add/{product}', function (\App\Models\Product $product) {
        $data = request()->validate([
            'size' => 'required|string',
            'color' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $existingItem = \App\Models\CartItem::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('selected_size', $data['size'])
            ->where('selected_color', $data['color'])
            ->first();
        
        if ($existingItem) {
            $existingItem->increment('quantity', $data['quantity']);
        } else {
            \App\Models\CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'selected_size' => $data['size'],
                'selected_color' => $data['color'],
                'quantity' => $data['quantity']
            ]);
        }
        
        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину');
    })->name('cart.add');
    
    // Обновить количество в корзине
    Route::post('/cart/update/{cartItem}', function (\App\Models\CartItem $cartItem) {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }
        
        $data = request()->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        $cartItem->update(['quantity' => $data['quantity']]);
        
        return response()->json(['success' => true]);
    })->name('cart.update');
    
    // Удалить из корзины
    Route::delete('/cart/remove/{cartItem}', function (\App\Models\CartItem $cartItem) {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }
        
        $cartItem->delete();
        
        return response()->json(['success' => true]);
    })->name('cart.remove');
    
    // Оформление заказа
    Route::get('/cart/checkout', function () {
        $cartItems = \App\Models\CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }
        
        return view('cart.checkout', compact('cartItems'));
    })->name('cart.checkout');
    
    // Личный кабинет
    Route::get('/account', function () {
        return view('auth.account');
    })->name('account');
});

// ==============================================
// AJAX РОУТЫ ДЛЯ ИЗБРАННОГО
// ==============================================

Route::middleware(['auth'])->group(function () {
    // Добавить/удалить из избранного
    Route::post('/favorites', function () {
        $productId = request('product_id');
        $userId = auth()->id();
        
        $existing = \App\Models\Favorite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
            
        if ($existing) {
            $existing->delete();
            return response()->json(['success' => true, 'action' => 'removed']);
        } else {
            \App\Models\Favorite::create([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            return response()->json(['success' => true, 'action' => 'added']);
        }
    });
    
    // Удалить из избранного
    Route::delete('/favorites/{productId}', function ($productId) {
        \App\Models\Favorite::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->delete();
        return response()->json(['success' => true]);
    });
});

// Админка
Route::get('/admin', function () {
    return "<h1>Панель управления Chaos Shop</h1><p>Страница в разработке</p>";
});

// Подписка на рассылку
Route::post('/newsletter/subscribe', function () {
    return back()->with('success', 'Вы успешно подписались на рассылку!');
})->name('newsletter.subscribe');

// ==============================================
// ТЕСТОВЫЕ МАРШРУТЫ
// ==============================================

Route::get('/check-products', function () {
    $count = \App\Models\Product::count();
    echo "<h1>Проверка базы данных товаров</h1>";
    echo "<p>Товаров в базе: " . $count . "</p>";
    
    if ($count > 0) {
        $product = \App\Models\Product::first();
        echo "<p>Первый товар: <strong>" . $product->name . "</strong></p>";
        echo "<p>Цена: " . $product->price . "</p>";
        echo "<p>Старая цена: " . ($product->old_price ?: 'нет') . "</p>";
        echo "<p>Активен: " . ($product->is_active ? 'да' : 'нет') . "</p>";
        echo "<p>Популярный: " . ($product->is_popular ? 'да' : 'нет') . "</p>";
        
        $mainImage = $product->mainImage;
        echo "<p>MainImage relation: ";
        echo $mainImage ? "Есть (путь: " . $mainImage->image_path . ")" : "Нет";
        echo "</p>";
        
        echo "<hr><h3>Ручной расчет:</h3>";
        $hasDiscount = !empty($product->old_price) && $product->old_price > 0 && $product->old_price > $product->price;
        echo "<p>Есть скидка?: " . ($hasDiscount ? 'Да' : 'Нет') . "</p>";
        
        if ($hasDiscount) {
            $discountPercent = round((($product->old_price - $product->price) / $product->old_price) * 100);
            echo "<p>Процент скидки: " . $discountPercent . "%</p>";
        }
        
        $formattedPrice = number_format($product->price, 0, '', ' ') . ' RUB';
        echo "<p>Форматированная цена: " . $formattedPrice . "</p>";
    } else {
        echo "<p>В базе нет товаров! Нужно добавить товары в таблицу products.</p>";
    }
    
    echo "<hr><h3>Проверка популярных товаров:</h3>";
    $popularProducts = \App\Models\Product::where('is_active', 1)
        ->where('is_popular', 1)
        ->count();
    echo "<p>Популярных товаров: " . $popularProducts . "</p>";
});

Route::get('/test-home', function () {
    return view('home.index');
});

Route::get('/debug-products', function() {
    echo "<style>
        body {padding: 20px; font-family: Arial; background: #f5f5f5;}
        h1 {color: #333; border-bottom: 2px solid #666; padding-bottom: 10px;}
        h2 {color: #444; margin-top: 30px;}
        h3 {color: #555;}
        .success {color: green; font-weight: bold;}
        .error {color: red; font-weight: bold;}
        .warning {color: orange; font-weight: bold;}
        pre {background: #eee; padding: 10px; border-radius: 5px; overflow-x: auto;}
        code {background: #f0f0f0; padding: 2px 5px; border-radius: 3px;}
        .card {background: white; border: 1px solid #ddd; border-radius: 5px; padding: 15px; margin: 10px 0;}
        img {max-width: 200px; border: 1px solid #ccc; margin: 5px;}
    </style>";
    
    echo "<h1>Диагностика популярных товаров</h1>";
    
    $popularProducts = \App\Models\Product::where('is_active', 1)
        ->where('is_popular', 1)
        ->take(4)
        ->get();
    
    echo "<h2>1. Популярные товары (найдено: <span class='" . ($popularProducts->count() > 0 ? 'success' : 'error') . "'>{$popularProducts->count()}</span>)</h2>";
    
    if ($popularProducts->count() === 0) {
        echo "<div class='card error'>";
        echo "<p>НЕТ популярных товаров в базе!</p>";
        echo "<p>Проверьте в таблице products:</p>";
        echo "<ul>";
        echo "<li>Поле is_active должно быть = 1</li>";
        echo "<li>Поле is_popular должно быть = 1</li>";
        echo "</ul>";
        
        $allProducts = \App\Models\Product::take(5)->get(['id', 'name', 'is_active', 'is_popular']);
        if ($allProducts->count() > 0) {
            echo "<p>Первые 5 товаров в базе:</p>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Название</th><th>is_active</th><th>is_popular</th></tr>";
            foreach ($allProducts as $p) {
                echo "<tr>";
                echo "<td>{$p->id}</td>";
                echo "<td>{$p->name}</td>";
                echo "<td class='" . ($p->is_active ? 'success' : 'error') . "'>{$p->is_active}</td>";
                echo "<td class='" . ($p->is_popular ? 'success' : 'error') . "'>{$p->is_popular}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        echo "</div>";
        return;
    }
    
    foreach ($popularProducts as $index => $product) {
        echo "<div class='card'>";
        echo "<h3>Товар #" . ($index + 1) . ": <strong>{$product->name}</strong> (ID: {$product->id})</h3>";
        
        echo "<p><strong>Данные товара:</strong></p>";
        echo "<ul>";
        echo "<li>Цена: {$product->price} RUB</li>";
        echo "<li>Старая цена: " . ($product->old_price ?: 'нет') . "</li>";
        echo "<li>is_active: <span class='" . ($product->is_active ? 'success' : 'error') . "'>{$product->is_active}</span></li>";
        echo "<li>is_popular: <span class='" . ($product->is_popular ? 'success' : 'error') . "'>{$product->is_popular}</span></li>";
        echo "</ul>";
        
        $images = \App\Models\ProductImage::where('product_id', $product->id)->get();
        
        echo "<p><strong>Изображения (найдено: <span class='" . ($images->count() > 0 ? 'success' : 'error') . "'>{$images->count()}</span>):</strong></p>";
        
        if ($images->count() === 0) {
            echo "<p class='error'>У товара нет изображений в таблице product_images!</p>";
            
            echo "<p>SQL для добавления изображения:</p>";
            echo "<pre>INSERT INTO product_images (product_id, image_path, is_main, order_num) VALUES ";
            echo "({$product->id}, 'images/product/g" . ($index + 1) . ".jpg', 1, 1);</pre>";
        } else {
            foreach ($images as $image) {
                echo "<div style='margin: 15px 0; padding: 10px; border: 1px solid #ddd; border-radius: 5px; background: #f9f9f9;'>";
                echo "<p><strong>Изображение ID: {$image->id}</strong></p>";
                echo "<p>Путь в БД: <code>{$image->image_path}</code></p>";
                echo "<p>is_main: <span class='" . ($image->is_main ? 'success' : 'warning') . "'>{$image->is_main}</span></p>";
                
                $imageModel = new \App\Models\ProductImage();
                $imageModel->image_path = $image->image_path;
                
                $imageUrl = $imageModel->image_url;
                echo "<p>Сгенерированный URL: <code>{$imageUrl}</code></p>";
                
                $fullPath = $imageModel->full_path;
                echo "<p>Полный путь на сервере: <code>" . (strlen($fullPath) > 100 ? substr($fullPath, 0, 100) . '...' : $fullPath) . "</code></p>";
                
                if ($fullPath && file_exists($fullPath)) {
                    echo "<p class='success'>Файл существует!</p>";
                    echo "<img src='{$imageUrl}' alt='Изображение товара' onerror='this.style.display=\"none\"'>";
                } else {
                    echo "<p class='error'>Файл НЕ существует!</p>";
                    
                    echo "<p>Попробуйте разместить файл по одному из путей:</p>";
                    echo "<ul>";
                    echo "<li><code>" . public_path('images/product/' . basename($image->image_path)) . "</code></li>";
                    echo "<li><code>" . public_path($image->image_path) . "</code></li>";
                    echo "<li><code>" . storage_path('app/public/' . $image->image_path) . "</code></li>";
                    echo "</ul>";
                }
                echo "</div>";
            }
        }
        
        echo "<p><strong>Главное изображение (через отношение \$product->mainImage):</strong></p>";
        $mainImage = $product->mainImage;
        
        if ($mainImage) {
            echo "<p class='success'>Найдено: {$mainImage->image_path}</p>";
            echo "<img src='{$mainImage->image_url}' alt='Главное изображение' onerror='this.style.display=\"none\"'>";
        } else {
            echo "<p class='warning'>Нет главного изображения (is_main = 1)</p>";
            echo "<p>Установите is_main = 1 для одного из изображений товара:</p>";
            echo "<pre>UPDATE product_images SET is_main = 1 WHERE product_id = {$product->id} LIMIT 1;</pre>";
        }
        echo "</div>";
    }
});

Route::get('/test-auth', function() {
    echo "<h1>Тест авторизации</h1>";
    
    $userCount = \App\Models\User::count();
    echo "<p>Пользователей в базе: {$userCount}</p>";
    
    if ($userCount > 0) {
        $user = \App\Models\User::first();
        echo "<p>Первый пользователь: {$user->email}</p>";
        echo "<p>Пароль хеш: " . substr($user->password, 0, 20) . "...</p>";
    } else {
        echo "<p>Нет пользователей! Нужно зарегистрироваться.</p>";
    }
    
    echo "<hr>";
    echo "<p><a href='/register'>Регистрация</a> | <a href='/login'>Вход</a></p>";
});