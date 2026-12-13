<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Ruang Belajar') }}</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('ruang-belajar-theme');
            document.documentElement.setAttribute('data-theme', savedTheme === 'light' ? 'light' : 'dark');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/pixel-quest.css') }}?v={{ filemtime(public_path('css/pixel-quest.css')) }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
@php
    $authUser = auth()->user();
    $hudMaterialsCount = $authUser ? \App\Models\Material::where('user_id', $authUser->id)->count() : 0;
    $hudXp = $hudMaterialsCount * 100;
    $hudLevel = intdiv($hudXp, 500) + 1;
    $hudXpPercent = (int) round((($hudXp % 500) / 500) * 100);
@endphp

<div class="app-shell">
    <aside class="app-sidebar">
        <a class="brand-lockup" href="{{ route('dashboard') }}">
            <span class="brand-mark"><i class="bi bi-journal-richtext"></i></span>
            <span>
                <strong>Ruang Belajar</strong>
                <small>Materi Digital</small>
            </span>
        </a>

        <div class="sidebar-caption">MENU UTAMA</div>
        <nav class="nav flex-column app-nav">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
            </a>
            <a class="nav-link {{ request()->routeIs('materials.*') ? 'active' : '' }}" href="{{ route('materials.index') }}">
                <i class="bi bi-journal-bookmark-fill"></i><span>Materi</span>
            </a>
            @if($authUser && $authUser->isAdmin())
                <a class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}" href="{{ route('subjects.index') }}">
                    <i class="bi bi-book-half"></i><span>Mata Pelajaran</span>
                </a>
            @endif
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i><span>Laporan</span>
            </a>
        </nav>

        <div class="sidebar-caption sidebar-caption-secondary">AKUN</div>
        <nav class="nav flex-column app-nav">
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}">
                <i class="bi bi-person-circle"></i><span>Profil Saya</span>
            </a>
        </nav>

        <div class="sidebar-spacer"></div>
        @if($authUser)
            <div class="sidebar-level">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span><i class="bi bi-stars me-1"></i> Level {{ $hudLevel }}</span>
                    <span>{{ $hudXpPercent }}%</span>
                </div>
                <progress class="level-track" value="{{ $hudXpPercent }}" max="100" aria-label="Progres XP menuju level berikutnya"></progress>
                <small>{{ $hudXp }} XP terkumpul</small>
            </div>
            <div class="sidebar-user">
                <span class="user-avatar">{{ mb_strtoupper(mb_substr($authUser->name, 0, 1)) }}</span>
                <span class="user-details">
                    <strong>{{ $authUser->name }}</strong>
                    <small>{{ ucfirst($authUser->role) }}</small>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                    @csrf
                    <button type="submit" class="icon-button" aria-label="Keluar" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        @endif
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <form action="{{ route('materials.index') }}" method="GET" class="topbar-search">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari materi pembelajaran...">
                <span class="search-hint">Enter</span>
            </form>
            <div class="topbar-actions">
                <span class="topbar-date"><i class="bi bi-calendar3 me-2"></i>{{ now()->translatedFormat('l, d M Y') }}</span>
                <button type="button" class="theme-toggle" id="themeToggle" aria-label="Ganti tema" title="Ganti tema">
                    <i class="bi bi-sun-fill theme-icon-light"></i>
                    <i class="bi bi-moon-stars-fill theme-icon-dark"></i>
                </button>
                @if($authUser)
                    <a class="topbar-profile" href="{{ route('profile.show') }}">
                        <span class="user-avatar">{{ mb_strtoupper(mb_substr($authUser->name, 0, 1)) }}</span>
                        <span class="profile-name">{{ $authUser->name }}</span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                @endif
            </div>
        </header>

        <main class="app-content">
            @if(session('achievement'))
                <div class="achievement-notice">
                    <span class="notice-icon"><i class="bi bi-trophy-fill"></i></span>
                    <div><strong>Pencapaian baru terbuka!</strong><span>{{ session('achievement') }}</span></div>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong class="d-block mb-2">Terjadi kesalahan validasi:</strong>
                    <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer">Ruang Belajar <span>·</span> Sistem Pengelolaan Materi Pembelajaran</footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const root = document.documentElement;
        const toggle = document.getElementById('themeToggle');

        if (toggle) {
            toggle.addEventListener('click', function () {
                const nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', nextTheme);
                localStorage.setItem('ruang-belajar-theme', nextTheme);
            });
        }
    })();
</script>
@stack('scripts')
</body>
</html>
