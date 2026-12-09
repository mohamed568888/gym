<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        /* الوضع الداكن بالخلفية الرياضية (الافتراضي في الصفحات الداخلية) */
        body.gym-system-bg:not(.gym-light-mode) {
            background-color: #0d1015;
            background-image: linear-gradient(rgba(10, 13, 18, 0.68),
                    rgba(10, 13, 18, 0.78)), url("{{ asset('images/gym/system-bg.png') }}");
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        body.gym-system-bg:not(.gym-light-mode) .navbar {
            background-color: rgba(15, 18, 24, 0.92) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(200, 16, 46, 0.35) !important;
        }

        body.gym-system-bg:not(.gym-light-mode) .navbar .navbar-brand,
        body.gym-system-bg:not(.gym-light-mode) .navbar .nav-link,
        body.gym-system-bg:not(.gym-light-mode) .navbar .dropdown-toggle,
        body.gym-system-bg:not(.gym-light-mode) #toggleSystemThemeBtn {
            color: #f1f5f9 !important;
            font-weight: 700;
        }

        body.gym-system-bg:not(.gym-light-mode) .navbar .nav-link:hover,
        body.gym-system-bg:not(.gym-light-mode) .navbar .nav-link.active {
            color: #ff3b5c !important;
        }

        body.gym-system-bg:not(.gym-light-mode) .navbar .dropdown-menu {
            background-color: #161a22;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        body.gym-system-bg:not(.gym-light-mode) .navbar .dropdown-item {
            color: #e2e8f0;
        }

        body.gym-system-bg:not(.gym-light-mode) .navbar .dropdown-item:hover {
            background-color: rgba(200, 16, 46, 0.25);
            color: #ffffff;
        }

        body.gym-system-bg:not(.gym-light-mode) main h1,
        body.gym-system-bg:not(.gym-light-mode) main h2,
        body.gym-system-bg:not(.gym-light-mode) main h3,
        body.gym-system-bg:not(.gym-light-mode) main h4,
        body.gym-system-bg:not(.gym-light-mode) main h5,
        body.gym-system-bg:not(.gym-light-mode) main h6,
        body.gym-system-bg:not(.gym-light-mode) main label {
            color: #f8fafc !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .card,
        body.gym-system-bg:not(.gym-light-mode) main .bg-white,
        body.gym-system-bg:not(.gym-light-mode) main .table-responsive {
            background-color: rgba(18, 22, 29, 0.85) !important;
            backdrop-filter: blur(8px);
            color: #f1f5f9 !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45) !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .form-control,
        body.gym-system-bg:not(.gym-light-mode) main .form-select {
            background-color: rgba(26, 31, 41, 0.92) !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            color: #ffffff !important;
            border-radius: 10px;
        }

        body.gym-system-bg:not(.gym-light-mode) main .form-control::placeholder {
            color: #94a3b8 !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .form-control:focus,
        body.gym-system-bg:not(.gym-light-mode) main .form-select:focus {
            border-color: #e11d48 !important;
            box-shadow: 0 0 0 0.2rem rgba(225, 29, 72, 0.25) !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .table {
            color: #f1f5f9 !important;
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(255, 255, 255, 0.05);
        }

        body.gym-system-bg:not(.gym-light-mode) main .table thead th {
            background-color: rgba(12, 15, 20, 0.92) !important;
            color: #e2e8f0 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            font-weight: 700;
        }

        body.gym-system-bg:not(.gym-light-mode) main .table tbody td {
            border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
            color: #e2e8f0 !important;
            vertical-align: middle;
        }

        body.gym-system-bg:not(.gym-light-mode) main .btn-primary,
        body.gym-system-bg:not(.gym-light-mode) main .btn-dark {
            background-color: #c8102e !important;
            border-color: #c8102e !important;
            color: #ffffff !important;
            font-weight: 700;
            border-radius: 10px;
        }

        body.gym-system-bg:not(.gym-light-mode) main .btn-primary:hover,
        body.gym-system-bg:not(.gym-light-mode) main .btn-dark:hover {
            background-color: #a30b24 !important;
            border-color: #a30b24 !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .btn-secondary,
        body.gym-system-bg:not(.gym-light-mode) main .btn-light,
        body.gym-system-bg:not(.gym-light-mode) main .btn-outline-secondary {
            background-color: rgba(30, 36, 48, 0.9) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
            color: #f1f5f9 !important;
            border-radius: 10px;
        }

        /* الوضع العادي الفاتح مع خلفية الجيم الفاتحة */
        body.gym-light-mode {
            background-color: #f4f6f9 !important;
            background-image: linear-gradient(rgba(244, 246, 249, 0.68),
                    rgba(244, 246, 249, 0.78)), url("{{ asset('images/gym/system-light-bg.png') }}") !important;
            background-size: cover !important;
            background-position: center center !important;
            background-attachment: fixed !important;
            background-repeat: no-repeat !important;
            color: #1e293b !important;
            min-height: 100vh;
        }

        body.gym-light-mode .navbar {
            background-color: #ffffff !important;
            backdrop-filter: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        body.gym-light-mode .navbar .navbar-brand,
        body.gym-light-mode .navbar .nav-link,
        body.gym-light-mode .navbar .dropdown-toggle,
        body.gym-light-mode #toggleSystemThemeBtn {
            color: #1e293b !important;
            font-weight: 700;
        }

        body.gym-light-mode main h1,
        body.gym-light-mode main h2,
        body.gym-light-mode main h3,
        body.gym-light-mode main h4,
        body.gym-light-mode main h5,
        body.gym-light-mode main h6,
        body.gym-light-mode main label {
            color: #1e293b !important;
        }

        body.gym-light-mode main .card,
        body.gym-light-mode main .bg-white,
        body.gym-light-mode main .table-responsive {
            background-color: #ffffff !important;
            backdrop-filter: none !important;
            color: #1e293b !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05) !important;
        }

        body.gym-light-mode main .form-control,
        body.gym-light-mode main .form-select {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #1e293b !important;
            border-radius: 10px;
        }

        body.gym-light-mode main .table {
            color: #1e293b !important;
            --bs-table-bg: #ffffff;
            --bs-table-hover-bg: #f8fafc;
        }

        body.gym-light-mode main .table thead th {
            background-color: #f1f5f9 !important;
            color: #334155 !important;
            border-bottom: 1px solid #e2e8f0 !important;
            font-weight: 700;
        }

        body.gym-light-mode main .table tbody td {
            border-bottom: 1px solid #f1f5f9 !important;
            color: #1e293b !important;
            vertical-align: middle;
        }

        /* توضيح جميع النصوص والعناوين والأرقام داخل الكروت والصفحات في الدارك مود */
        body.gym-system-bg:not(.gym-light-mode) main,
        body.gym-system-bg:not(.gym-light-mode) main .card,
        body.gym-system-bg:not(.gym-light-mode) main .card-body,
        body.gym-system-bg:not(.gym-light-mode) main .card-header,
        body.gym-system-bg:not(.gym-light-mode) main .bg-white {
            color: #f8fafc !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .text-muted,
        body.gym-system-bg:not(.gym-light-mode) main .text-secondary,
        body.gym-system-bg:not(.gym-light-mode) main .text-dark,
        body.gym-system-bg:not(.gym-light-mode) main small,
        body.gym-system-bg:not(.gym-light-mode) main .small,
        body.gym-system-bg:not(.gym-light-mode) main span:not(.badge) {
            color: #e2e8f0 !important;
        }

        /* توضيح البادجات الفاتحة داخل الجداول في الدارك مود */
        body.gym-system-bg:not(.gym-light-mode) main .badge.bg-light {
            background-color: rgba(255, 255, 255, 0.14) !important;
            color: #f8fafc !important;
            border-color: rgba(255, 255, 255, 0.22) !important;
        }

        /* الحفاظ على ألوان الحالات الواضحة (إيراد / مصروف / نشط) */
        body.gym-system-bg:not(.gym-light-mode) main .text-success {
            color: #4ade80 !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .text-danger {
            color: #fb7185 !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .text-warning {
            color: #facc15 !important;
        }

        /* توضيح أزرار التعديل والروابط الإجرائية داخل الجداول في الدارك مود */
        body.gym-system-bg:not(.gym-light-mode) main .table .btn,
        body.gym-system-bg:not(.gym-light-mode) main .table a.btn {
            opacity: 1 !important;
            font-weight: 700 !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .table .btn-outline-dark,
        body.gym-system-bg:not(.gym-light-mode) main .table .btn-dark,
        body.gym-system-bg:not(.gym-light-mode) main .table .btn-secondary,
        body.gym-system-bg:not(.gym-light-mode) main .table .btn-outline-secondary {
            background-color: rgba(59, 130, 246, 0.2) !important;
            border: 1px solid rgba(96, 165, 250, 0.65) !important;
            color: #93c5fd !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .table .btn-outline-dark:hover,
        body.gym-system-bg:not(.gym-light-mode) main .table .btn-dark:hover,
        body.gym-system-bg:not(.gym-light-mode) main .table .btn-secondary:hover,
        body.gym-system-bg:not(.gym-light-mode) main .table .btn-outline-secondary:hover {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .table .btn-outline-danger,
        body.gym-system-bg:not(.gym-light-mode) main .table .btn-danger {
            background-color: rgba(225, 29, 72, 0.22) !important;
            border: 1px solid rgba(251, 113, 133, 0.7) !important;
            color: #fda4af !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .table .btn-outline-danger:hover,
        body.gym-system-bg:not(.gym-light-mode) main .table .btn-danger:hover {
            background-color: #e11d48 !important;
            border-color: #e11d48 !important;
            color: #ffffff !important;
        }

        /* توحيد الصناديق والمربعات الفاتحة داخل الكروت في الدارك مود (مثل صندوق السلة الفارغة في POS) */
        body.gym-system-bg:not(.gym-light-mode) main .card .bg-white,
        body.gym-system-bg:not(.gym-light-mode) main .card .bg-light,
        body.gym-system-bg:not(.gym-light-mode) main .card .alert-light,
        body.gym-system-bg:not(.gym-light-mode) main .card>div:not(.card-header):not(.card-body):not(.table-responsive) {
            background-color: rgba(25, 30, 40, 0.72) !important;
            color: #cbd5e1 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }

        body.gym-system-bg:not(.gym-light-mode) main .card .bg-white *,
        body.gym-system-bg:not(.gym-light-mode) main .card .bg-light *,
        body.gym-system-bg:not(.gym-light-mode) main .card .alert-light * {
            color: #cbd5e1 !important;
        }
    </style>
</head>

<body class="{{ request()->routeIs('dashboard') || request()->is('dashboard') ? 'dashboard-page' : 'gym-system-bg' }}">
    <div id="app">

        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <!-- شعار أو اسم السيستم -->
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/dashboard') }}">
                    <img src="{{ asset('images/gym/1.') }}" alt="{{ config('app.name', 'Gym System') }}"
                        style="height: 36px; width: auto; object-fit: contain; border-radius: 6px;"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                    <span>{{ config('app.name', 'Gym System') }}</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar (روابط أقسام السيستم - تظهر للمسجلين فقط) -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold text-primary' : '' }}"
                                    href="{{ route('dashboard') }}">الرئيسية</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('members.*') ? 'active fw-bold text-primary' : '' }}"
                                    href="{{ route('members.index') }}">الأعضاء</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('packages.*') ? 'active fw-bold text-primary' : '' }}"
                                    href="{{ route('packages.index') }}">الباقات</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('attendance.*') ? 'active fw-bold text-primary' : '' }}"
                                    href="{{ route('attendance.index') }}">بوابة الحضور</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pos.*') ? 'active fw-bold text-primary' : '' }}"
                                    href="{{ route('pos.index') }}">نقطة البيع POS</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-bold text-primary' : '' }}"
                                    href="{{ route('products.index') }}">المخزن</a>
                            </li>
                            <!-- يظهر فقط لو كان المستخدم مدير (Admin) -->
                            @if (auth()->user()->role == 'admin')
                                <li class="nav-item">
                                    <a class="nav-link text-warning fw-bold" href="{{ route('finance.index') }}">💰 الخزينة
                                        والماليات</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('users.index') }}">👥 إدارة المستخدمين</a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar (زر تبديل الوضع + تسجيل الدخول أو اسم المستخدم وخروج) -->
                    <ul class="navbar-nav ms-auto align-items-center gap-2">
                        @unless (request()->routeIs('dashboard') || request()->is('dashboard'))
                            <li class="nav-item">
                                <button type="button" id="toggleSystemThemeBtn"
                                    class="btn btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-2"
                                    style="border: 1px solid rgba(200, 16, 46, 0.45);">
                                    <span id="themeToggleIcon">☀️</span>
                                    <span id="themeToggleText">الوضع العادي</span>
                                </button>
                            </li>
                        @endunless

                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle fw-bold" href="#"
                                    role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                    v-pre>
                                    👤 {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggleSystemThemeBtn');
            const toggleIcon = document.getElementById('themeToggleIcon');
            const toggleText = document.getElementById('themeToggleText');
            const isDashboard =
                {{ request()->routeIs('dashboard') || request()->is('dashboard') ? 'true' : 'false' }};

            if (isDashboard) {
                document.body.classList.remove('gym-light-mode');
                return;
            }

            const storageKey = 'gym_system_light_mode';

            function applyThemeState(isLight) {
                if (isLight) {
                    document.body.classList.add('gym-light-mode');
                    if (toggleIcon) toggleIcon.textContent = '🌙';
                    if (toggleText) toggleText.textContent = 'الوضع الداكن';
                } else {
                    document.body.classList.remove('gym-light-mode');
                    if (toggleIcon) toggleIcon.textContent = '☀️';
                    if (toggleText) toggleText.textContent = 'الوضع العادي';
                }
            }

            const savedLightMode = localStorage.getItem(storageKey) === '1';
            applyThemeState(savedLightMode);

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    const currentlyLight = document.body.classList.contains('gym-light-mode');
                    const nextLightState = !currentlyLight;
                    localStorage.setItem(storageKey, nextLightState ? '1' : '0');
                    applyThemeState(nextLightState);
                });
            }
        });
    </script>
</body>

</html>
