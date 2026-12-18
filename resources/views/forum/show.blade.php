@extends('layouts.app')

@section('title', 'Resep Kopi Komunitas')

@section('content')
    @php
        $viewerReaction = auth()->check()
            ? $brewLog->reactions->firstWhere('user_id', auth()->id())
            : null;
    @endphp

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Resep Komunitas</div>
            <h1 class="page-title">{{ $brewLog->bean->nama_kopi ?? 'Resep Seduh' }}</h1>
            <p class="page-subtitle">
                Dibagikan oleh {{ $brewLog->user->name }} pada {{ $brewLog->created_at->format('d M Y, H:i') }}
            </p>
        </div>

        @if ($brewLog->image_path)
            <section class="card" style="margin-bottom: 20px;">
                <img
                    src="{{ asset('storage/'.$brewLog->image_path) }}"
                    alt="Foto resep {{ $brewLog->bean->nama_kopi ?? 'kopi' }}"
                    style="width: 100%; max-height: 520px; object-fit: contain; border-radius: 10px;"
                >
            </section>
        @endif

        <section class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <h2 class="card-title">Tanggapan Komunitas</h2>
                <div style="display: flex; gap: 10px;">
                    @auth
                        <form method="POST" action="{{ route('forum.reaction', $brewLog) }}">
                            @csrf
                            <input type="hidden" name="value" value="1">
                            <button
                                type="submit"
                                class="btn {{ $viewerReaction?->value === 1 ? 'btn-primary' : 'btn-secondary' }}"
                            >
                                &#128077; Suka {{ $brewLog->likes_count }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('forum.reaction', $brewLog) }}">
                            @csrf
                            <input type="hidden" name="value" value="-1">
                            <button
                                type="submit"
                                class="btn {{ $viewerReaction?->value === -1 ? 'btn-primary' : 'btn-secondary' }}"
                            >
                                &#128078; Tidak Suka {{ $brewLog->dislikes_count }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary">
                            &#128077; Suka {{ $brewLog->likes_count }}
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-secondary">
                            &#128078; Tidak Suka {{ $brewLog->dislikes_count }}
                        </a>
                    @endauth
                </div>
            </div>
        </section>
        <div class="header-actions">
            <a href="{{ route('forum.index') }}" class="btn btn-secondary">&larr; Kembali ke Forum</a>
        </div>
    </div>

    <div class="brew-preview">
        <div class="brew-preview-item">
            <span class="brew-preview-label">Alat Seduh</span>
            <span class="brew-preview-val">{{ $brewLog->alat_seduh }}</span>
        </div>
        <div class="brew-preview-item">
            <span class="brew-preview-label">Rasio</span>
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

    <section class="card" style="margin-bottom: 20px;">
        <div class="card-header">
            <h2 class="card-title">Parameter Seduh</h2>
            <span class="badge badge-caramel">{{ $brewLog->alat_seduh }}</span>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Biji Kopi</div>
                <div class="detail-value">{{ $brewLog->bean->nama_kopi ?? '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Roastery &amp; Asal</div>
                <div class="detail-value">
                    {{ $brewLog->bean->roastery ?? '-' }}@if ($brewLog->bean?->origin) &middot; {{ $brewLog->bean->origin }}@endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Grind Size</div>
                <div class="detail-value">{{ $brewLog->grind_size }}</div>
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
                <div class="detail-label">Suhu Air</div>
                <div class="detail-value mono">{{ $brewLog->suhu_air !== null ? $brewLog->suhu_air.' °C' : '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Waktu Seduh</div>
                <div class="detail-value mono">{{ $brewLog->waktu_detik }} detik ({{ $brewLog->waktu_format }})</div>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Tasting Notes &amp; Catatan</h2>
        </div>
        @if ($brewLog->tasting_notes)
            <p style="margin: 0; line-height: 1.7; color: var(--ink-dark); white-space: pre-line;">{{ $brewLog->tasting_notes }}</p>
        @else
            <p style="margin: 0; color: var(--ink-muted); font-style: italic;">Belum ada catatan rasa untuk resep ini.</p>
        @endif
    </section>
@endsection
