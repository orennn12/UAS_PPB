<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ByteCamp')</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }

        /* Navbar */
        .navbar-brand span { color: #4f46e5; font-weight: 700; }
        .navbar { box-shadow: 0 2px 10px rgba(0,0,0,.08); }

        /* Sidebar */
        .sidebar { min-height: calc(100vh - 56px); background: #1e1e2e; }
        .sidebar .nav-link { color: #a0aec0; border-radius: 8px; margin-bottom: 4px; padding: 10px 16px; transition: all .2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #4f46e5; color: #fff; }
        .sidebar .nav-link i { width: 20px; }
        .sidebar-heading { color: #6b7280; font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; padding: 12px 16px 6px; }

        /* Cards */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f2f5; border-radius: 12px 12px 0 0 !important; font-weight: 600; }

        /* Badges */
        .badge-admin  { background: #4f46e5; }
        .badge-member { background: #10b981; }

        /* Buttons */
        .btn-primary { background: #4f46e5; border-color: #4f46e5; }
        .btn-primary:hover { background: #4338ca; border-color: #4338ca; }

        /* Page title */
        .page-title { font-size: 1.4rem; font-weight: 700; color: #1a1a2e; }
    </style>

    @stack('styles')
</head>
<body>

{{-- â•â•â• NAVBAR â•â•â• --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('login') }}">
            <i class="bi bi-code-slash fs-4" style="color:#4f46e5"></i>
            <span>Byte<span style="color:#1a1a2e">Camp</span></span>
        </a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-muted small">
                <i class="bi bi-person-circle me-1"></i>
                {{ Auth::user()->name }}
                <span class="badge ms-1 {{ Auth::user()->isAdmin() ? 'badge-admin' : 'badge-member' }}">
                    {{ Auth::user()->role }}
                </span>
            </span>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>
</nav>

{{-- â•â•â• LAYOUT: Sidebar + Content â•â•â• --}}
<div class="container-fluid p-0">
    <div class="row g-0">

        {{-- Sidebar --}}
        <div class="col-md-2 sidebar py-3 px-2">
            <p class="sidebar-heading">Menu</p>
            <nav class="nav flex-column">
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.members.index') }}"
                       class="nav-link {{ request()->routeIs('admin.members*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i>Data Member
                    </a>
                    <a href="{{ route('admin.members.create') }}"
                       class="nav-link {{ request()->routeIs('admin.members.create') ? 'active' : '' }}">
                        <i class="bi bi-person-plus me-2"></i>Tambah Member
                    </a>
                @else
                    <a href="{{ route('profile') }}"
                       class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <i class="bi bi-person-circle me-2"></i>Profil Saya
                    </a>
                @endif
            </nav>
        </div>

        {{-- Main Content --}}
        <div class="col-md-10 p-4">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

    </div>
</div>

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
