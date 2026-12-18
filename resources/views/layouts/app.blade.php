<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Androngawi Coffee') — Jurnal Seduh & Stok Biji Kopi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/androngawi.css') }}">
</head>
<body>
    <div class="mobile-topbar">
        <a href="{{ route('dashboard') }}" style="font-family: var(--font-display); font-weight: 700; font-size: 1.05rem;">
            Androngawi Coffee
        </a>
        <nav class="mobile-nav-links">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Ringkasan</a>
            <a href="{{ route('beans.index') }}" class="{{ request()->routeIs('beans.*') ? 'active' : '' }}">Beans</a>
            <a href="{{ route('brew-logs.index') }}" class="{{ request()->routeIs('brew-logs.*') ? 'active' : '' }}">Brew Logs</a>
            <a href="{{ route('forum.index') }}" class="{{ request()->routeIs('forum.*') ? 'active' : '' }}">Forum</a>
        </nav>
    </div>

    <div class="app-shell">
        <aside class="sidebar">
            <div>
                <a href="{{ route('dashboard') }}" class="brand">
                    <div class="brand-mark">A</div>
                    <div>
                        <div class="brand-name">Androngawi Coffee</div>
                        <div class="brand-sub">Brew &amp; Bean Journal</div>
                    </div>
                </a>

                <nav class="nav-section">
                    <div class="nav-label">Menu Utama</div>

                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="9" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="5" rx="1"></rect>
                            <rect x="14" y="12" width="7" height="9" rx="1"></rect>
                            <rect x="3" y="16" width="7" height="5" rx="1"></rect>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('beans.index') }}" class="nav-link {{ request()->routeIs('beans.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2C7 2 4 6.5 4 12s3 10 8 10 8-4.5 8-10S17 2 12 2Z"></path>
                            <path d="M12 2c-1.5 3.5-1.5 6.5 0 10s1.5 6.5 0 10"></path>
                        </svg>
                        <span>Stok Biji Kopi</span>
                    </a>

                    <a href="{{ route('brew-logs.index') }}" class="nav-link {{ request()->routeIs('brew-logs.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 8h1a4 4 0 1 1 0 8h-1"></path>
                            <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"></path>
                            <line x1="6" y1="2" x2="6" y2="4"></line>
                            <line x1="10" y1="2" x2="10" y2="4"></line>
                            <line x1="14" y1="2" x2="14" y2="4"></line>
                        </svg>
                        <span>Jurnal Seduh</span>
                    </a>

                    <a href="{{ route('forum.index') }}" class="nav-link {{ request()->routeIs('forum.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"></path>
                        </svg>
                        <span>Forum Resep</span>
                    </a>
                </nav>

                <div class="nav-section">
                    <div class="nav-label">Aksi Cepat</div>
                    <a href="{{ route('beans.create') }}" class="nav-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <line x1="12" y1="8" x2="12" y2="16"></line>
                            <line x1="8" y1="12" x2="16" y2="12"></line>
                        </svg>
                        <span>Tambah Biji Baru</span>
                    </a>
                    <a href="{{ route('brew-logs.create') }}" class="nav-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z"></path>
                        </svg>
                        <span>Catat Seduhan</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-footer">
                @auth
                    <div class="user-pill">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div style="min-width: 0;">
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-email">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout">
                            Keluar Akun
                        </button>
                    </form>
                @endauth
            </div>
        </aside>

        <main class="main-area">
            <div class="cream-panel">
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        <span>✓</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error" role="alert">
                        <span>!</span>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <span>!</span>
                        <div>
                            <strong>Terdapat kesalahan pada input:</strong>
                            <ul style="margin: 6px 0 0; padding-left: 18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
