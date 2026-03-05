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
            ->with('mainImage')
            ->paginate(12);
    } else {
        $products = $category->products()->where('is_active', true)->with('mainImage')->paginate(12);
    }
    
    return view('categories.show', compact('category', 'products'));
})->name('categories.show');

// Страница подкатегории
Route::get('/category/{parent_slug}/{sub_slug}', function ($parent_slug, $sub_slug) {
    $parentCategory = \App\Models\Category::where('slug', $parent_slug)->firstOrFail();
    $subcategory = \App\Models\Category::where('slug', $sub_slug)
        ->where('parent_id', $parentCategory->id)
        ->firstOrFail();
    
    $products = $subcategory->products()->where('is_active', true)->with('mainImage')->paginate(12);
    
    return view('categories.subcategory', compact('parentCategory', 'subcategory', 'products'));
})->name('category.subcategory');

// Страница товара
Route::get('/product/{id}', function ($id) {
    $product = \App\Models\Product::with('productImages', 'category')
        ->where('is_active', true)
        ->findOrFail($id);
    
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
            'quantity' => 'required|integer|min:1'
        ]);
        
        $existingItem = \App\Models\CartItem::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('selected_size', $data['size'])
            ->first();
        
        if ($existingItem) {
            $existingItem->increment('quantity', $data['quantity']);
        } else {
            \App\Models\CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'selected_size' => $data['size'],
                'selected_color' => null,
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

// ==============================================
// МАРШРУТ ДЛЯ ПРОВЕРКИ АДМИНА
// ==============================================

Route::get('/check-admin', function () {
    if (!auth()->check()) {
        return response()->json([
            'error' => 'Вы не авторизованы',
            'login_url' => url('/login')
        ]);
    }
    
    $user = auth()->user();
    
    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'is_admin' => isset($user->is_admin) ? $user->is_admin : 'поле отсутствует',
        'all_attributes' => $user->getAttributes()
    ]);
})->middleware('auth');

// ==============================================
// АДМИН ПАНЕЛЬ (С КОНТРОЛЛЕРАМИ)
// ==============================================

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    
    // Главная админки
    Route::get('/', function () {
        $user = auth()->user();
        
        if (!isset($user->is_admin) || $user->is_admin != 1) {
            abort(403, 'Доступ запрещен. У вас нет прав администратора.');
        }
        
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Управление товарами
    Route::get('/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');
    
    // Управление категориями
    Route::get('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
    
    // Управление слайдером
    Route::get('/sliders', [App\Http\Controllers\Admin\SliderController::class, 'index'])->name('sliders.index');
    Route::get('/sliders/create', [App\Http\Controllers\Admin\SliderController::class, 'create'])->name('sliders.create');
    Route::post('/sliders', [App\Http\Controllers\Admin\SliderController::class, 'store'])->name('sliders.store');
    Route::get('/sliders/{id}/edit', [App\Http\Controllers\Admin\SliderController::class, 'edit'])->name('sliders.edit');
    Route::put('/sliders/{id}', [App\Http\Controllers\Admin\SliderController::class, 'update'])->name('sliders.update');
    Route::delete('/sliders/{id}', [App\Http\Controllers\Admin\SliderController::class, 'destroy'])->name('sliders.destroy');
    
    // Управление пользователями
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
});