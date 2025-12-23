<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Công Nguyễn – Nền tảng đặt lịch khám trực tuyến')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font + Icons --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- GIỮ NGUYÊN TOÀN BỘ CSS CŨ --}}
    <style>
        :root {
            --bc-primary: #0d6efd;
            --bc-primary-soft: #e7f1ff;
            --bc-bg: #f4f7fb;
        }

        * { font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }

        body { background: var(--bc-bg); }

        .bc-navbar {
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.9);
        }

        .bc-logo { font-weight: 700; letter-spacing: .03em; }
        .bc-logo span { color: var(--bc-primary); }

        .bc-hero {
            background: linear-gradient(135deg, #e7f1ff, #f5fbff);
            border-radius: 24px;
            padding: 32px 28px;
        }

        .bc-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #ffffff;
            font-size: 12px;
            color: #0d6efd;
            border: 1px solid rgba(13,110,253,.15);
        }

        .bc-search-box {
            background: #fff;
            border-radius: 999px;
            padding: 6px 6px 6px 18px;
            box-shadow: 0 10px 30px rgba(15,23,42,0.08);
        }

        .bc-search-box input {
            border: none;
            box-shadow: none;
        }
        .bc-search-box input:focus { outline: none; box-shadow: none; }

        .bc-section-title { font-size: 20px; font-weight: 600; }
        .bc-chip { border-radius: 999px; padding: 4px 10px; font-size: 12px; background: #f3f4f6; }

        .bc-card-soft {
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(15,23,42,0.06);
        }
        .bc-card-soft:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 40px rgba(15,23,42,0.10);
            transition: all .2s ease;
        }

        .bc-feature-icon {
            width: 40px; height: 40px; border-radius: 999px;
            display: flex; align-items: center; justify-content: center;
            background: var(--bc-primary-soft); color: var(--bc-primary);
            font-size: 20px;
        }

        .bc-service-card {
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            padding: 14px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .bc-service-icon {
            width: 44px; height: 44px; border-radius: 16px;
            background: #eff6ff;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: var(--bc-primary);
        }

        .bc-doctor-card img { border-radius: 16px; }

        footer {
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg bc-navbar sticky-top border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand bc-logo d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-cn.png') }}"
                 alt="Logo Công Nguyễn"
                 style="height: 38px; width: 38px; border-radius: 50%; object-fit: cover;">
            <span>Công<span>Nguyễn</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto ms-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('booking') }}">Đặt lịch</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('doctors.index') }}">Bác sĩ</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Liên hệ</a></li>
            </ul>

            {{-- RIGHT --}}
            <ul class="navbar-nav ms-auto align-items-center">

                {{-- Nếu đã đăng nhập --}}
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Lịch khám của tôi</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="post" class="px-2 mb-1">@csrf
                                    <button class="btn btn-sm btn-outline-secondary w-100">Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </li>

                {{-- Nếu chưa đăng nhập --}}
                @else
                    <li class="nav-item me-2">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Đăng ký</a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>


{{-- MAIN CONTENT + FLASH MESSAGE --}}
<main class="container py-4">

    {{-- FLASH SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FLASH ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>


{{-- FOOTER --}}
<footer class="py-3 mt-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center small text-muted">
        <span>© {{ date('Y') }} Công Nguyễn – Nền tảng đặt lịch khám trực tuyến.</span>
        <span><i class="bi bi-shield-lock me-1"></i>Bảo mật & an toàn dữ liệu</span>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
