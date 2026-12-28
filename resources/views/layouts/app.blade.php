<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Sistem Restoran</title>
    <link rel="stylesheet" href="{{ asset('resto-ui/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('resto-ui/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('resto-ui/modules.css') }}">
    @if(auth()->user()?->isViewer())
        <link rel="stylesheet" href="{{ asset('resto-ui/viewer.css') }}">
        <script defer src="{{ asset('resto-ui/viewer.js') }}"></script>
    @endif
    <script defer src="{{ asset('resto-ui/bootstrap.bundle.min.js') }}"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow-sm resto-nav" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand fw-bold" href="@yield('indexUrl')">
                <i class="bi bi-shop me-2" aria-hidden="true"></i>Resto Management
            </a>
            @auth
                <div class="resto-account d-flex align-items-center gap-3">
                    <div class="text-white text-end">
                        <span class="d-block fw-semibold user-name">{{ auth()->user()->name }}</span>
                        @if(auth()->user()->role === 'admin')
                            <span class="badge bg-danger text-uppercase">Admin</span>
                        @elseif(auth()->user()->role === 'manager')
                            <span class="badge bg-warning text-dark text-uppercase">Manager</span>
                        @else
                            <span class="badge bg-info text-dark text-uppercase">{{ auth()->user()->role }}</span>
                        @endif
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Logout
                        </button>
                    </form>
                </div>
            @else
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a>
                </div>
            @endauth
        </div>
    </nav>
    <main class="container pb-5">
        <div class="@yield('width')">
            @if(auth()->user()?->isViewer())
                <div class="viewer-nav">
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('home') }}">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke Dashboard
                    </a>
                    <span class="view-only"><i class="bi bi-eye me-1"></i>Hanya lihat</span>
                </div>
            @else
            <a class="btn btn-outline-secondary btn-sm resto-back" href="{{ route('home') }}">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke Dashboard
            </a>
            @endif
            @foreach(['success' => 'success', 'error' => 'danger'] as $key => $type)
                @if(session($key))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        <i class="bi {{ $type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle' }} me-2"></i>{{ session($key) }}
                        <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
            @endforeach
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <section class="card shadow-sm border-0 resto-card overflow-hidden" aria-labelledby="module-title">
                <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center">
                    <h1 id="module-title" class="h5 mb-0 fw-bold text-secondary">
                        <i class="bi @yield('icon') me-2" aria-hidden="true"></i>@yield('title')
                    </h1>
                    @if(auth()->user()?->isViewer())
                        @include('user.search')
                    @elseif(trim($__env->yieldContent('toolbar')))
                        <div class="resto-toolbar">@yield('toolbar')</div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @yield('content')
                </div>
            </section>
        </div>
    </main>
</body>
</html>
