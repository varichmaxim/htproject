<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Страница информаций</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    @vite(['resources/css/shoes.css'])
    <link rel="stylesheet" href="{{ asset('shoes.css') }}">
   

</head>
<body>
    <h1>Интернет-магазин</h1>
    <main style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 20px;">
        <img src="{{ asset('images/shoes.png') }}" alt="Кроссовки Urban Run" style="max-width: 400px; width: 100%; height: auto;">
        <h2>Кроссовки Urban Run</h2>
        <h2>{{ $product->title ?? 'Кроссовки Urban Run' }}</h2>
        <p>{{ $product->description ?? '' }}</p>
        @if(!empty($product->price))
        <strong>Цена: {{ number_format($product->price, 0, ',', ' ') }} ₽</strong>
        @endif



</body>
</html>