@extends('layouts.app')

@section('title', 'Forum Resep Kopi')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Komunitas Barista</div>
            <h1 class="page-title">Forum Resep Kopi</h1>
            <p class="page-subtitle">Temukan dan bagikan resep seduh dari komunitas Androngawi Coffee.</p>
        </div>
        <div class="header-actions">
            @if (auth()->check() && session('auth_provider') === 'google')
                <a href="{{ route('brew-logs.index') }}" class="btn btn-primary">Bagikan Resepmu</a>
            @else
                <a href="{{ route('google.redirect') }}" class="btn btn-primary">Masuk Google untuk Berbagi</a>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('forum.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="Cari resep, biji kopi, alat, atau barista..."
        >
        <button type="submit" class="btn btn-secondary">Cari Resep</button>
        @if (request()->filled('search'))
            <a href="{{ route('forum.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    @if ($brewLogs->isEmpty())
        <div class="empty-state">
            <h3>Belum ada resep yang dibagikan</h3>
            <p>Bagikan resep dari detail jurnal seduhmu agar barista lain bisa mencobanya.</p>
            <a href="{{ route('brew-logs.index') }}" class="btn btn-primary">Buka Jurnal Seduh</a>
        </div>
    @else
        <div class="two-col-grid">
            @foreach ($brewLogs as $log)
                <a href="{{ route('forum.show', $log) }}" class="card" style="display: block;">
                    @if ($log->image_path)
                        <img
                            src="{{ asset('storage/'.$log->image_path) }}"
                            alt="Foto {{ $log->bean->nama_kopi ?? 'resep kopi' }}"
                            style="width: 100%; height: 180px; object-fit: cover; border-radius: 10px; margin-bottom: 14px;"
                            loading="lazy"
                        >
                    @endif
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">{{ $log->bean->nama_kopi ?? 'Resep Seduh' }}</h2>
                            <div style="font-size: 0.8rem; color: var(--ink-muted); margin-top: 4px;">
                                Dibagikan oleh {{ $log->user->name }} &middot; {{ $log->created_at->format('d M Y') }}
                            </div>
                        </div>
                        <span class="badge badge-caramel">{{ $log->alat_seduh }}</span>
                    </div>

                    @if ($log->bean)
                        <div style="font-size: 0.82rem; color: var(--ink-muted); margin-bottom: 12px;">
                            {{ $log->bean->roastery }}@if ($log->bean->origin) &middot; {{ $log->bean->origin }}@endif
                        </div>
                    @endif

                    <div style="display: flex; flex-wrap: wrap; gap: 12px; font-size: 0.82rem; color: var(--ink-muted);">
                        <span class="mono">Rasio {{ $log->brew_ratio }}</span>
                        <span class="mono">{{ rtrim(rtrim(number_format($log->dose_gram, 1, '.', ''), '0'), '.') }}g &rarr; {{ rtrim(rtrim(number_format($log->yield_gram, 1, '.', ''), '0'), '.') }}g</span>
                        <span class="mono">{{ $log->waktu_format }}</span>
                        <span class="stars">{{ str_repeat('★', $log->rating) }}<span class="star-empty">{{ str_repeat('★', 5 - $log->rating) }}</span></span>
                    </div>

                    @if ($log->tasting_notes)
                        <p style="margin: 12px 0 0; color: var(--ink-muted); font-size: 0.86rem; line-height: 1.6;">
                            {{ \Illuminate\Support\Str::limit($log->tasting_notes, 150) }}
                        </p>
                    @endif

                    <div style="margin-top: 14px; color: var(--caramel-600); font-size: 0.82rem; font-weight: 700;">
                        {{ $log->likes_count }} suka &middot; {{ $log->dislikes_count }} tidak suka &middot; Lihat resep &rarr;
                    </div>
                </a>
            @endforeach
        </div>

        @include('components.pagination', ['paginator' => $brewLogs])
    @endif
@endsection
