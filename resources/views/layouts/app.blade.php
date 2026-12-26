<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PopShop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('catalog') }}">PopShop</a>

            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link" href="{{ route('catalog') }}">Каталог</a>
                <a class="nav-link" href="{{ route('cart.index') }}">
                    Корзина
                    <span class="badge bg-warning text-dark">{{ array_sum(session('cart', [])) }}</span>
                </a>

                @guest
                    <a class="nav-link" href="{{ route('login') }}">Вход</a>
                    <a class="nav-link" href="{{ route('register') }}">Регистрация</a>
                @endguest

                @auth
                    <a class="nav-link" href="{{ route('orders.index') }}">Мои заказы</a>
                    @if (auth()->user()->isAdmin())
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Админ-панель</a>
                    @endif
                    <span class="navbar-text me-lg-3">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Выйти</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <p class="small text-secondary">Учебный магазин. Заказы не отправляются. Используйте вымышленные данные.</p>
        @yield('content')
    </main>

    <footer class="bg-dark text-light text-center py-3 mt-auto">
        <small>&copy; {{ date('Y') }} PopShop</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>