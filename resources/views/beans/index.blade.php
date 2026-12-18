@extends('layouts.app')

@section('title', 'Stok Biji Kopi')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Inventaris Roastery</div>
            <h1 class="page-title">Stok Biji Kopi</h1>
            <p class="page-subtitle">Kelola koleksi biji kopi, umur degassing sejak tanggal sangrai, dan sisa gram secara otomatis.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('beans.create') }}" class="btn btn-primary">+ Tambah Biji Kopi</a>
        </div>
    </div>

    <form method="GET" action="{{ route('beans.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="Cari nama kopi, roastery, origin, proses..."
        >

        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
        </select>

        <select name="roast_level" class="form-select">
            <option value="">Semua Roast Level</option>
            @foreach ($roastLevels as $level)
                <option value="{{ $level }}" {{ request('roast_level') === $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-secondary">Filter</button>
        @if (request()->hasAny(['search', 'status', 'roast_level']))
            <a href="{{ route('beans.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    @if ($beans->isEmpty())
        <div class="empty-state">
            <h3>Belum ada data biji kopi</h3>
            <p>Mulai tambahkan biji kopi ke rak Androngawi Coffee untuk melacak stok dan fase degassing.</p>
            <a href="{{ route('beans.create') }}" class="btn btn-primary">+ Tambah Biji Pertama</a>
        </div>
    @else
        <div class="cards-grid">
            @foreach ($beans as $bean)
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
                <article class="card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
                    <div>
                        <div style="display: flex; justify-content: space-between; gap: 8px; align-items: flex-start;">
                            <div>
                                <a href="{{ route('beans.show', $bean) }}" style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; color: var(--ink-dark);">
                                    {{ $bean->nama_kopi }}
                                </a>
                                <div style="font-size: 0.82rem; color: var(--ink-muted); margin-top: 2px;">
                                    {{ $bean->roastery }}
                                </div>
                            </div>
                            <span class="badge {{ $bean->status === 'aktif' ? 'badge-sage' : 'badge-terracotta' }}">
                                {{ ucfirst($bean->status) }}
                            </span>
                        </div>

                        <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px;">
                            <span class="badge badge-caramel">{{ $bean->roast_level }}</span>
                            @if ($bean->proses)
                                <span class="badge badge-slate">{{ $bean->proses }}</span>
                            @endif
                            <span class="badge {{ $degassingBadge }}">
                                H+{{ $bean->umur_degassing_hari }} &middot; {{ $bean->degassing_label }}
                            </span>
                        </div>

                        <div style="margin-top: 14px; font-size: 0.82rem; color: var(--ink-muted); display: flex; flex-direction: column; gap: 4px;">
                            <div><strong>Origin:</strong> {{ $bean->origin ?: '-' }}</div>
                            <div><strong>Roast Date:</strong> {{ $bean->roast_date->format('d M Y') }}</div>
                            <div><strong>Total Seduhan:</strong> {{ $bean->brew_logs_count }} kali</div>
                        </div>

                        <div style="margin-top: 14px;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.8rem;">
                                <span style="color: var(--ink-muted);">Sisa Stok</span>
                                <span class="mono" style="font-weight: 600;">
                                    {{ rtrim(rtrim(number_format($bean->sisa_gram, 1, '.', ''), '0'), '.') }}g / {{ rtrim(rtrim(number_format($bean->berat_awal_gram, 1, '.', ''), '0'), '.') }}g ({{ $pct }}%)
                                </span>
                            </div>
                            <div class="stock-bar-wrap">
                                <div class="stock-bar-fill {{ $pct <= 20 ? 'low' : '' }}" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; padding-top: 12px; border-top: 1px solid #efe4d6;">
                        <a href="{{ route('brew-logs.create', ['bean_id' => $bean->id]) }}" class="btn btn-accent btn-sm">
                            Seduh
                        </a>
                        <div class="action-row">
                            <a href="{{ route('beans.show', $bean) }}" class="btn btn-secondary btn-sm">Detail</a>
                            <a href="{{ route('beans.edit', $bean) }}" class="btn btn-ghost btn-sm">Edit</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @include('components.pagination', ['paginator' => $beans])
    @endif
@endsection
