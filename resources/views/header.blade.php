<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Интернет-магазин</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link rel="stylesheet" rel='index.css'>

</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('shop.index') }}">Мой Магазин</a>
        <a class="btn btn-outline-light" href="{{ route('shop.card') }}">
            Корзина ({{ count(session('cart', [])) }})
        </a>

    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted">{{ $product->description }}</p>
                        <div class="mt-auto">
                            <p class="fs-5 fw-bold">{{ $product->price }} ₽</p>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">В корзину</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <body class="page-body">

    <!-- Шапка -->
    <header class="header">
        <div class="container header-inner">
            <a href="{{ route('shop.index') }}" class="logo">
                <span>🛍️</span>
                <span>Мой Магазин</span>
            </a>

            <a href="{{ route('shop.card') }}" class="cart-link">
                <span>🛒 Корзина</span>
                <span class="card-count">{{ count(session('cart', [])) }}</span>
            </a>
        </div>
    </header>

    <!-- Основной контент -->
    <main class="container">
        @if(session('success'))
            <div class="alert-success">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="catalog-header">
            <h1 class="catalog-title">Каталог товаров</h1>
            <span class="catalog-meta">Найдено товаров: {{ count($products) }}</span>
        </div>

        <div class="products-grid">
            @forelse($products as $product)
                <article class="product-card">
                    <div class="product-cover">📦</div>

                    <div class="product-body">
                        <h2 class="product-title">{{ $product->name }}</h2>
                        <p class="product-desc">{{ $product->description }}</p>

                        <div class="product-footer">
                            <span class="product-price">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>

                            <form action="{{ route('card.add', $product->id) }}" method="POST" class="product-form">
                                @csrf
                                <button type="submit" class="btn-add">+ В корзину</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3 class="empty-title">Товаров пока нет</h3>
                    <p class="empty-text">Добавьте записи в таблицу <code>products</code>, чтобы они появились на витрине.</p>
                </div>
            @endforelse
        </div>
    </main>

</body>

</div>
</body>
</html>
