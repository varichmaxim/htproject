<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Product;
use App\Models\SearchLog;

// 1. Главная страница — форма регистрации (registrationpage.blade.php)

Route::get('/shoes', function () {
    $product = Product::where('page_route', 'shoes')->first();
    return view('shoes', compact('product'));
})->name('shoes');

Route::get('/pykzak', function () {
    $product = Product::where('page_route', 'pykzak')->first();
    return view('pykzak', compact('product'));
})->name('pykzak');

Route::get('/clock', function () {
    $product = Product::where('page_route', 'clock')->first();
    return view('clock', compact('product'));
})->name('clock');

Route::get('/card', function (Request $request) {
    $search = trim($request->input('search', ''));

    if ($search !== '') {
        // Ищем товар в базе данных без учёта регистра (ILIKE)
        $product = Product::where('title', 'ILIKE', "%{$search}%")
            ->orWhere('description', 'ILIKE', "%{$search}%")
            ->first();

        // Сохраняем запрос в таблицу search_logs
        SearchLog::create([
            'user_id' => Auth::id(),
            'query_text' => $search,
            'results_count' => $product ? 1 : 0,
        ]);

        // Если товар найден и у него указана страница — перекидываем на неё
        if ($product && $product->page_route) {
            return redirect()->route($product->page_route);
        }
    } // <-- Эта скобка закрывает условие if ($search !== '')

    return view('card', compact('search'));
})->name('card');


Route::view('/', 'registrationpage')->name('registration.form');

// 2. Обработка формы регистрации и сохранение в БД
Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'email' => ['required', 'email', 'max:150'],
        'password' => ['required', 'string', 'min:4', 'max:255'],
    ], [
        'email.required' => 'Введите адрес электронной почты.',
        'email.email' => 'Введите корректный адрес почты (например, user@mail.ru).',
        'password.required' => 'Введите пароль.',
        'password.min' => 'Пароль должен содержать минимум 4 символа.',
    ]);

    $user = User::firstOrCreate(
        ['email' => $validated['email']],
        [
            'name' => explode('@', $validated['email'])[0],
            'password' => $validated['password'],
        ]
    );

    Auth::login($user);

    return redirect()->route('card');
})->name('register.submit');

// 3. Страница каталога с поиском по базе данных (card.blade.php)
Route::get('/card', function (Request $request) {
    $search = trim($request->input('search', ''));
    $query = Product::query();

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('title', 'ILIKE', "%{$search}%")
              ->orWhere('description', 'ILIKE', "%{$search}%");
        });

        $products = $query->get();

        SearchLog::create([
            'user_id' => Auth::id(),
            'query_text' => $search,
            'results_count' => $products->count(),
        ]);
    } else {
        $products = $query->get();
    }

    return view('card', compact('products', 'search'));
})->name('card');

// 4. Остальные страницы магазина
Route::get('/box', function () {
    return view('box');
})->name('shop.box');

Route::get('/imageshoes', function () {
    return view('imageshoes');
})->name('imageshoes');

Route::get('/novinki', function () {
    return view('novinki');
})->name('novinki');

Route::get('/all-products', function () {
    return view('allproducts');
})->name('allproducts');

Route::get('/skidka', function () {
    return view('skidka');
})->name('skidka');

Route::get('/shoes', function () {
    return view('shoes');
})->name('shoes');

Route::get('/bag', function () {
    return view('bag');
})->name('bag');



