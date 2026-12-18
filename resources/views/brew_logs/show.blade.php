@extends('layouts.app')

@section('title', 'Detail Jurnal Seduh')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Detail Ekstraksi</div>
            <h1 class="page-title">
                {{ $brewLog->bean->nama_kopi ?? 'Jurnal Seduh' }}
                @if ($brewLog->is_favorite)
                    <span style="color: var(--caramel-500); font-size: 1.4rem;" title="Resep Favorit">★</span>
                @endif
            </h1>
            <p class="page-subtitle">
                Diseduh pada {{ $brewLog->created_at->format('d M Y, H:i') }} &middot; {{ $brewLog->bean->roastery ?? '-' }}
            </p>
        </div>
        <div class="header-actions">
            <a href="{{ route('brew-logs.index') }}" class="btn btn-secondary">&larr; Daftar Jurnal</a>

            <form method="POST" action="{{ route('brew-logs.favorite', $brewLog) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-secondary">
                    {{ $brewLog->is_favorite ? '★ Hapus Favorit' : '☆ Tandai Favorit' }}
                </button>
            </form>

            @if (session('auth_provider') === 'google')
                <form method="POST" action="{{ route('brew-logs.share', $brewLog) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-secondary">
                        {{ $brewLog->is_public ? 'Tarik dari Forum' : 'Bagikan ke Forum' }}
                    </button>
                </form>
            @else
                <a href="{{ route('google.redirect') }}" class="btn btn-secondary">Masuk Google untuk Berbagi</a>
            @endif

            @if ($brewLog->is_public)
                <a href="{{ route('forum.show', $brewLog) }}" class="btn btn-ghost">Lihat di Forum</a>
            @endif

            <a href="{{ route('brew-logs.edit', $brewLog) }}" class="btn btn-primary">Edit</a>

            <form method="POST" action="{{ route('brew-logs.destroy', $brewLog) }}" onsubmit="return confirm('Hapus jurnal seduh ini? Dosis kopi akan dikembalikan ke sisa stok biji.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>

    <div class="brew-preview">
        <div class="brew-preview-item">
            <span class="brew-preview-label">Alat Seduh</span>
            <span class="brew-preview-val">{{ $brewLog->alat_seduh }}</span>
        </div>
        <div class="brew-preview-item">
            <span class="brew-preview-label">Rasio Seduh</span>
            <span class="brew-preview-val">{{ $brewLog->brew_ratio }}</span>
        </div>
        <div class="brew-preview-item">
            <span class="brew-preview-label">Durasi</span>
            <span class="brew-preview-val">{{ $brewLog->waktu_format }}</span>
        </div>
        <div class="brew-preview-item">
            <span class="brew-preview-label">Rating</span>
            <span class="brew-preview-val">{{ $brewLog->rating }} / 5 ★</span>
        </div>
    </div>

    <div class="card" style="margin-bottom: 20px;">
        <div class="card-header">
            <h2 class="card-title">Parameter Seduh</h2>
            @if ($brewLog->bean)
                <a href="{{ route('beans.show', $brewLog->bean) }}" class="btn btn-ghost btn-sm">Lihat Biji Kopi &rarr;</a>
            @endif
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Biji Kopi</div>
                <div class="detail-value">{{ $brewLog->bean->nama_kopi ?? '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Grind Size</div>
                <div class="detail-value">{{ $brewLog->grind_size }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Suhu Air</div>
                <div class="detail-value mono">{{ $brewLog->suhu_air !== null ? $brewLog->suhu_air.' °C' : '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Dosis Kopi</div>
                <div class="detail-value mono">{{ rtrim(rtrim(number_format($brewLog->dose_gram, 1, '.', ''), '0'), '.') }} gram</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Yield / Total Air</div>
                <div class="detail-value mono">{{ rtrim(rtrim(number_format($brewLog->yield_gram, 1, '.', ''), '0'), '.') }} gram</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Durasi (Detik)</div>
                <div class="detail-value mono">{{ $brewLog->waktu_detik }} detik ({{ $brewLog->waktu_format }})</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Tasting Notes &amp; Catatan</h2>
        </div>

        @if ($brewLog->tasting_notes)
            <p style="margin: 0; line-height: 1.7; color: var(--ink-dark); white-space: pre-line;">{{ $brewLog->tasting_notes }}</p>
        @else
            <p style="margin: 0; color: var(--ink-muted); font-style: italic;">Belum ada catatan rasa untuk seduhan ini.</p>
        @endif
    </div>
@endsection
