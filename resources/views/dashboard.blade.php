@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Ringkasan Barista</div>
            <h1 class="page-title">Halo, {{ auth()->user()->name }}</h1>
            <p class="page-subtitle">Pantau stok biji kopi spesialti dan performa seduhan harianmu di Androngawi Coffee.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('beans.create') }}" class="btn btn-secondary">+ Tambah Biji</a>
            <a href="{{ route('brew-logs.create') }}" class="btn btn-primary">+ Catat Seduhan</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card dark">
            <div class="stat-label">Stok Biji Aktif</div>
            <div class="stat-value">{{ $stats['active_beans'] }}</div>
            <div class="stat-meta">dari {{ $stats['total_beans'] }} total koleksi biji</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Sisa Biji</div>
            <div class="stat-value mono">{{ number_format($stats['total_remaining_gram'], 0, ',', '.') }} g</div>
            <div class="stat-meta">siap diseduh di rak</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Seduhan</div>
            <div class="stat-value">{{ $stats['total_brews'] }}</div>
            <div class="stat-meta">{{ $stats['favorite_brews'] }} resep ditandai favorit</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Rata-rata Rating</div>
            <div class="stat-value">{{ $stats['avg_rating'] > 0 ? $stats['avg_rating'].' / 5' : '-' }}</div>
            <div class="stat-meta">evaluasi kualitas rasa</div>
        </div>
    </div>

    <div class="two-col-grid">
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Biji Kopi Aktif Terbaru</h2>
                <a href="{{ route('beans.index') }}" class="btn btn-ghost btn-sm">Lihat Semua &rarr;</a>
            </div>

            @if ($activeBeans->isEmpty())
                <div class="empty-state" style="padding: 28px 16px;">
                    <h3>Belum ada stok biji aktif</h3>
                    <p>Tambahkan biji kopi pertamamu untuk mulai melacak degassing dan sisa gram.</p>
                    <a href="{{ route('beans.create') }}" class="btn btn-accent btn-sm">Tambah Biji Kopi</a>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach ($activeBeans as $bean)
                        @php
                            $pct = $bean->berat_awal_gram > 0
                                ? min(100, max(0, round(($bean->sisa_gram / $bean->berat_awal_gram) * 100)))
                                : 0;
                            $degassingBadge = match ($bean->degassing_label) {
                                'Peak / Siap seduh' => 'badge-sage',
                                'Masih degassing' => 'badge-amber',
                                'Stabil' => 'badge-caramel',
                                default => 'badge-slate',
                            };
                        @endphp
                        <a href="{{ route('beans.show', $bean) }}" style="display: block; padding: 14px 16px; border-radius: 12px; background: var(--cream-100); border: 1px solid var(--cream-border);">
                            <div style="display: flex; justify-content: space-between; gap: 10px; align-items: flex-start;">
                                <div>
                                    <div style="font-weight: 700; color: var(--ink-dark);">{{ $bean->nama_kopi }}</div>
                                    <div style="font-size: 0.8rem; color: var(--ink-muted); margin-top: 2px;">
                                        {{ $bean->roastery }} &middot; {{ $bean->roast_level }}
                                    </div>
                                </div>
                                <span class="badge {{ $degassingBadge }}">
                                    H+{{ $bean->umur_degassing_hari }} &middot; {{ $bean->degassing_label }}
                                </span>
                            </div>

                            <div style="display: flex; justify-content: space-between; font-size: 0.78rem; color: var(--ink-muted); margin-top: 10px;">
                                <span>Sisa stok</span>
                                <span class="mono" style="color: var(--ink-dark); font-weight: 600;">
                                    {{ rtrim(rtrim(number_format($bean->sisa_gram, 1, '.', ''), '0'), '.') }}g / {{ rtrim(rtrim(number_format($bean->berat_awal_gram, 1, '.', ''), '0'), '.') }}g
                                </span>
                            </div>
                            <div class="stock-bar-wrap">
                                <div class="stock-bar-fill {{ $pct <= 20 ? 'low' : '' }}" style="width: {{ $pct }}%;"></div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Jurnal Seduh Terbaru</h2>
                <a href="{{ route('brew-logs.index') }}" class="btn btn-ghost btn-sm">Lihat Semua &rarr;</a>
            </div>

            @if ($recentBrews->isEmpty())
                <div class="empty-state" style="padding: 28px 16px;">
                    <h3>Belum ada catatan seduh</h3>
                    <p>Catat parameter seduh (alat, grind size, rasio, waktu) agar resep terbaikmu selalu terdokumentasi.</p>
                    <a href="{{ route('brew-logs.create') }}" class="btn btn-accent btn-sm">Catat Seduhan Pertama</a>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach ($recentBrews as $log)
                        <a href="{{ route('brew-logs.show', $log) }}" style="display: block; padding: 14px 16px; border-radius: 12px; background: var(--cream-100); border: 1px solid var(--cream-border);">
                            <div style="display: flex; justify-content: space-between; gap: 10px; align-items: center;">
                                <div style="font-weight: 700; color: var(--ink-dark);">
                                    {{ $log->bean->nama_kopi ?? 'Biji Kopi' }}
                                    @if ($log->is_favorite)
                                        <span title="Resep Favorit" style="color: var(--caramel-500); margin-left: 4px;">★</span>
                                    @endif
                                </div>
                                <span class="badge badge-caramel">{{ $log->alat_seduh }}</span>
                            </div>

                            <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 8px; font-size: 0.8rem; color: var(--ink-muted);">
                                <span class="mono">Rasio {{ $log->brew_ratio }}</span>
                                <span class="mono">{{ rtrim(rtrim(number_format($log->dose_gram, 1, '.', ''), '0'), '.') }}g &rarr; {{ rtrim(rtrim(number_format($log->yield_gram, 1, '.', ''), '0'), '.') }}g</span>
                                <span class="mono">{{ $log->waktu_format }}</span>
                                <span class="stars">{{ str_repeat('★', $log->rating) }}<span class="star-empty">{{ str_repeat('★', 5 - $log->rating) }}</span></span>
                            </div>

                            @if ($log->tasting_notes)
                                <div style="margin-top: 6px; font-size: 0.82rem; color: var(--ink-muted); font-style: italic;">
                                    “{{ \Illuminate\Support\Str::limit($log->tasting_notes, 90) }}”
                                </div>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
