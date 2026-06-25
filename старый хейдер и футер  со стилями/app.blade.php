<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'КвизПлатформа')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        :root {
            --header-bg: #1e1b4b;
            --footer-bg: #111827;
            --indigo-light: #c7d2fe;
            --indigo: #818cf8;
            --indigo-hover: #6366f1;
            --text-gray: #9ca3af;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f3f4f6;
        }

        /* Хедер */
        .site-header {
            padding: 0;
            background: var(--header-bg);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            height: 64px;
        }

        .site-header .navbar {
            padding: 0 24px;
            height: 64px;
        }

        .site-header .navbar-brand {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: white;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            background-color: var(--indigo);
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .site-header .nav-link {
            color: var(--indigo-light) !important;
            padding: 8px 16px !important;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            margin-right: 4px;
            transition: all 0.2s;
        }

        .site-header .nav-link:hover,
        .site-header .nav-link.active {
            background-color: rgba(255,255,255,0.1);
            color: white !important;
        }

        .site-header .btn-outline-light {
            border: 2px solid var(--indigo);
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .site-header .btn-outline-light:hover {
            background-color: var(--indigo);
            color: white;
        }

        .site-header .btn-light {
            background-color: var(--indigo);
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            border: none;
        }

        .site-header .btn-light:hover {
            background-color: var(--indigo-hover);
            color: white;
        }

        .site-header .btn-sm {
            padding: 6px 14px;
            font-size: 13px;
        }

        .site-header .form-control-sm {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 8px;
        }

        .site-header .form-control-sm::placeholder {
            color: rgba(255,255,255,0.6);
        }

        .site-header .form-control-sm:focus {
            background: rgba(255,255,255,0.2);
            border-color: var(--indigo);
            color: white;
            box-shadow: none;
        }

        .dropdown-menu {
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            padding: 4px;
        }

        .dropdown-item {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background-color: #f3f4f6;
        }

        .navbar-toggler {
            border: none;
            padding: 4px;
            color: white;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Контент */
        .main-hero {
            padding: 2.25rem;
            background: white;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border: 1px solid #e5e7eb;
        }

        .btn-primary {
            background-color: var(--indigo);
            border-color: var(--indigo);
        }

        .btn-primary:hover {
            background-color: var(--indigo-hover);
            border-color: var(--indigo-hover);
        }

        .btn-outline-primary {
            border-color: var(--indigo);
            color: var(--indigo);
        }

        .btn-outline-primary:hover {
            background-color: var(--indigo);
            border-color: var(--indigo);
            color: white;
        }

        .btn-outline-secondary {
            border-color: #d1d5db;
            color: #374151;
        }

        .card {
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        .card-quiz {
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .card-quiz:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 30px rgba(99,102,241,0.12);
        }

        .badge.bg-secondary { background-color: #9ca3af !important; }
        .badge.bg-success { background-color: #10b981 !important; }
        .badge.bg-danger { background-color: #ef4444 !important; }

        /* Футер */
        .site-footer {
            padding: 32px 24px;
            background: var(--footer-bg);
            color: white;
            border-top: none;
        }

        .site-footer .navbar-brand {
            font-size: 18px;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }

        .site-footer .small {
            color: var(--text-gray);
            font-size: 14px;
        }

        .site-footer .footer-nav .nav-link {
            color: var(--text-gray);
            padding: 4px 12px;
            font-size: 14px;
            transition: color 0.2s;
        }

        .site-footer .footer-nav .nav-link:hover {
            color: white;
        }

        @media (min-width: 992px) {
            .site-header .navbar-brand {
                font-size: 22px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- ХЕДЕР -->
    <nav class="navbar navbar-expand-lg navbar-dark site-header sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <span class="logo-icon">Q</span>
                КвизПлатформа
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                @auth
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('quizzes.*') ? 'active' : '' }}"
                           href="{{ route('quizzes.index') }}">Мои викторины</a>
                    </li>
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                           href="#" data-bs-toggle="dropdown">Администрирование</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Обзор</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.users') }}">Пользователи</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.quizzes') }}">Викторины</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.sessions') }}">Сессии</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.activity-log') }}">Журнал действий</a></li>
                        </ul>
                    </li>
                    @endif
                </ul>
                <div class="d-flex ms-3 me-3">
                    <a href="{{ route('quizzes.create') }}" class="btn btn-sm btn-light me-2">Создать</a>
                    <a href="{{ route('quizzes.index') }}" class="btn btn-sm btn-outline-light">Викторины</a>
                </div>
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <form class="d-flex" action="{{ route('game.join') }}" method="POST">
                            @csrf
                            <input class="form-control form-control-sm me-2" type="text" name="join_code"
                                   placeholder="Код игры" maxlength="6" style="width:110px; text-transform:uppercase">
                            <button class="btn btn-sm btn-outline-light" type="submit">Войти</button>
                        </form>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->email }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
                @endauth
            </div>
        </div>
    </nav>

    <!-- КОНТЕНТ -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <!-- ФУТЕР -->
    <footer class="site-footer mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <a class="navbar-brand fw-bold mb-2 d-inline-block" href="{{ route('dashboard') }}">
                        <span class="logo-icon" style="width: 28px; height: 28px; font-size: 15px;">Q</span>
                        КвизПлатформа
                    </a>
                    <div class="small">
                        Платформа для проведения онлайн-викторин и квизов в реальном времени.
                    </div>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <ul class="nav justify-content-md-end footer-nav">
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Главная</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('quizzes.index') }}">Викторины</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">О нас</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Контакты</a></li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: #374151; margin: 20px 0;">
            <div class="text-center" style="font-size: 13px; color: #6b7280;">
                &copy; 2026 КвизПлатформа. Все права защищены.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        window.PUSHER_KEY = '{{ config('broadcasting.connections.pusher.key') }}';
        window.PUSHER_CLUSTER = '{{ config('broadcasting.connections.pusher.options.cluster') }}';
        window.CSRF_TOKEN = '{{ csrf_token() }}';
        window.AUTH_USER_ID = {{ auth()->id() ?? 'null' }};
        window.AUTH_USER_NAME = '{{ auth()->user()?->name ?? '' }}';
    </script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>