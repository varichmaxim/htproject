<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная страница</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
     @vite(['resources/css/registerpage.css'])

</head>
<body>
    <h1>Интернет-магазин</h1>
    <main class="auth-wrapper">
        <div class="auth-card">
            <h2 class="auth-title">Регистрация</h2>

           <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <div class="auth-group">
                    <label for="email" class="auth-label">Электронная почта</label>
                    <input type="email" id="email" name="email" class="auth-input" placeholder="example@mail.ru" required>
                </div>

                <div class="auth-group">
                    <label for="password" class="auth-label">Пароль</label>
                    <input type="password" id="password" name="password" class="auth-input" placeholder="Введите пароль" required>
                </div>

                <button type="submit" class="auth-btn">Войти</button>
            </form>
        </div>
    </main>
</body>
</html>


</body>
</html>