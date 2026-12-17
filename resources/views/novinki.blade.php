<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интернет-магазин</title>
    @vite(['resources/css/style.css'])
    <link rel="stylesheet" href="{{ asset('index.css') }}">
</head>
<body>
    <header>
        <h1>Интернет-магазин</h1>
        <nav>
            <a href="{{ route('shop.card') }}" class="tab-btn">Перейти в корзину (card)</a>
            <a href="{{ route('novinki') }}" class="tab-btn active">Новинки</a>
        </nav>
    </header>

    <main>
        <h2>Новинки магазина</h2>
        <p>Здесь отображаются новые поступления товаров.</p>
    </main>
</body>
</html>
