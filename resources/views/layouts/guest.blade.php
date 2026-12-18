<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') — Androngawi Coffee</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/androngawi.css') }}">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <section class="auth-hero">
                <div>
                    <div class="brand" style="padding: 0 0 18px; border-bottom-color: rgba(255, 232, 206, 0.12);">
                        <div class="brand-mark">A</div>
                        <div>
                            <div class="brand-name">Androngawi Coffee</div>
                            <div class="brand-sub">Brew &amp; Bean Journal</div>
                        </div>
                    </div>

                    <h1>Catat setiap gram, rasio, dan karakter rasa seduhanmu.</h1>
                    <p>
                        Kelola inventaris biji kopi spesialti, pantau fase degassing otomatis sejak tanggal sangrai, dan simpan resep seduh terbaikmu.
                    </p>

                    <div class="auth-highlights">
                        <div class="auth-highlight-item">
                            <span class="auth-dot"></span>
                            <span>Pemantauan umur degassing &amp; sisa stok otomatis</span>
                        </div>
                        <div class="auth-highlight-item">
                            <span class="auth-dot"></span>
                            <span>Kalkulasi rasio seduh &amp; durasi format mm:ss</span>
                        </div>
                        <div class="auth-highlight-item">
                            <span class="auth-dot"></span>
                            <span>Arsip tasting notes &amp; resep favorit pribadi</span>
                        </div>
                    </div>
                </div>

                <div style="font-size: 0.78rem; color: var(--ink-light-muted);">
                    &copy; {{ date('Y') }} Androngawi Coffee &middot; Specialty Coffee Logbook
                </div>
            </section>

            <section class="auth-panel">
                @if (session('success'))
                    <div class="alert alert-success">
                        <span>✓</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @yield('content')
            </section>
        </div>
    </div>
</body>
</html>
