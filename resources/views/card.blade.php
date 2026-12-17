<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина — Мой Магазин</title>
    @vite(['resources/css/style.css'])
</head>
<body>
    <header>
        <h1>Корзина — Мой Магазин</h1>
        <nav>
           
            
            
        </nav>
    </header>

    <!-- Графическая панель преимуществ с SVG-иконками -->
    <section class="features-grid">
        <div class="feature-card">
            <div class="feature-icon-box icon-blue">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="1" y="3" width="15" height="13"></rect>
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
            </div>
            <div class="feature-info">
                <h3 class="feature-title">Быстрая доставка</h3>
                <p class="feature-desc">Отправка заказов в день оформления</p>
            </div>
        </div>

        <div class="feature-card">
            <div class="feature-icon-box icon-green">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <polyline points="9 12 11 14 15 10"></polyline>
                </svg>
            </div>
            <div class="feature-info">
                <h3 class="feature-title">Гарантия качества</h3>
                <p class="feature-desc">Проверка каждого товара перед отправкой</p>
            </div>
        </div>
    </section>

    <section class="catalog-section">
        <!-- Заголовок и панель опций (вкладок) -->
        <div class="catalog-top">
            <h2 class="catalog-heading">Каталог товаров</h2>

                <div class="catalog-search">
                    <input 
                        type="text" 
                        id="productSearchInput" 
                        placeholder="Введите название товара..." 
                        style="padding: 8px 14px; border: 1px solid #ddd; border-radius: 20px; font-size: 14px; outline: none; width: 250px;"
                    >
                </div>
           

            <!-- Кнопки переключения опций -->
            <div class="catalog-tabs" id="catalogTabs">
              
                <a href="{{ route('allproducts') }}" class="tab-btn active" data-filter="all" id="allProductsLink">Все товары</a>
                <a href="{{ route('novinki') }}" class="tab-btn" data-filter="new" id="novinkiLink">Новинки</a>
                <a href="{{ route('skidka') }}" class="tab-btn" data-filter="sale" id="skidkaLink">Со скидкой</a>
               
                
                
            </div>
        </div>

        <!-- Сетка товаров с поддержкой фильтрации -->
        <div class="catalog-grid" id="catalogGrid">
            <article class="item-card" data-category="{{ $product->category ?? 'new' }}">
                <div class="item-badge">Новинка</div>

                <a href="{{ route('shop.box') }}" class="item-image" id="boxLink" style="text-decoration: none; display: block;">
             📦
             </a>
                <div class="item-image">📦</div>
                <div class="item-content">
                    <div class="item-bottom">
                        <form action="#" method="POST">
                            @csrf
                            <button type="submit" class="item-btn">В корзину</button>
                        </form>
                    </div>
                </div>
            </article>

            <!-- Демо-карточки -->
            <article class="item-card" data-category="new">
                <div class="item-badge">Новинка</div>
                <a href="{{ route('shoes') }}" class="item-image" id="shoesLink" style="text-decoration: none; display: block;">
                    👟
                </a>
                <div class="item-content">
                    <h3 class="item-title">Кроссовки Urban Run</h3>
                    <p class="item-desc">Лёгкие повседневные кроссовки с амортизирующей подошвой.</p>
                    <div class="item-bottom">
                        <span class="item-price">4 990 ₽</span>
                        <button type="button" class="item-btn">В корзину</button>
                    </div>
                </div>
            </article>

            <article class="item-card" data-category="hit">
                <div class="item-badge badge-dark">Хит</div>
                <a href="{{ route('bag') }}" class="item-image" id="bagLink" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    🎒
                </a>
                <div class="item-content">
                    <h3 class="item-title">Городской рюкзак</h3>
                    <p class="item-desc">Влагозащитная ткань и отделение для ноутбука до 15.6 дюймов.</p>
                    <div class="item-bottom">
                        <span class="item-price">3 490 ₽</span>
                        <button type="button" class="item-btn">В корзину</button>
                    </div>
                </div>
            </article>

            <article class="item-card" data-category="sale">
                <div class="item-badge badge-sale">-20%</div>
                 <a href="{{ route('clock') }}" class="item-image" id="clockLink" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                 ⌚
                 </a>

                <div class="item-content">
                    <h3 class="item-title">Смарт-часы Active</h3>
                    <p class="item-desc">Контроль пульса, уведомления и до 10 дней работы без подзарядки.</p>
                    <div class="item-bottom">
                        <span class="item-price">6 200 ₽</span>
                        <button type="button" class="item-btn">В корзину</button>
                    </div>
                </div>
            </article>
        </div>

        <!-- Сообщение, если в выбранной опции нет товаров -->
        <div class="catalog-empty" id="catalogEmpty" style="display: none;">
            В этой категории пока нет товаров.
        </div>
    </section>

    <script src="{{ asset('js/navigation.js') }}"></script>
</body>
</html>
