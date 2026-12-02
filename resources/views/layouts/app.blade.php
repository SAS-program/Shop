<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('icon.png') }}" type="image/png">
    <title>@yield('title', 'Чудо Обувь')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header class="header">
        <div class="header-left">
            <div style="display: flex; gap: 8px;">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('icon.png') }}" alt="Логотип" class="app-logo">
                </a>
                <b style="margin: auto;">Чудо Обувь</b>
            </div>
        </div>

        <h1 class="page-title">@yield('header-title', 'Главная страница')</h1>

        <nav class="header-nav">
            @auth
            <a href="{{ route('home') }}" class="btn-primary">Каталог</a>
            <a href="{{ route('cart.index') }}" class="btn-primary">Корзина ({{ count(session('cart', [])) }})</a>

            <!-- Кнопка только для Менеджера и Администратора -->
            @if(in_array(mb_strtolower(trim((string) auth()->user()->role)), ['manager', 'admin', 'менеджер', 'администратор']))
                <a href="{{ route('admin.orders') }}" class="btn-primary">Управление заказами</a>
            @endif

            <a href="{{ route('profile') }}" class="btn-primary">Профиль</a>

            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-primary" style="height: 45px;">Выйти</button>
            </form>
            @else
                <a href="{{ url('/login') }}" class="btn-primary">Войти</a>
                <a href="{{ url('/register') }}" class="btn-primary">Регистрация</a>
            @endauth
        </nav>

    </header>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>
