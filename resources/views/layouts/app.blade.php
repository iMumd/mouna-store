<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مونة | متجر المونة الفلسطينية')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" integrity="sha384-CfCrinSRH2IR6a4e6fy2q6ioOX7O6Mtm1L9vRvFZ1trBncWmMePhzvafv7oIcWiW" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">مونة</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="فتح القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('products.index') }}" @class(['nav-link', 'active' => request()->routeIs('products.*')])>المنتجات</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')])>من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('faq') }}" @class(['nav-link', 'active' => request()->routeIs('faq')])>أسئلة شائعة</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>تواصل معنا</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5 flex-grow-1">
        @yield('content')
    </main>

    <footer class="site-footer py-4">
        <div class="container">
            &copy; {{ date('Y') }} مونة. جميع الحقوق محفوظة.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
