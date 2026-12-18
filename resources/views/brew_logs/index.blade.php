@extends('layouts.app')

@section('title', 'Jurnal Seduh')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Catatan Ekstraksi</div>
            <h1 class="page-title">Jurnal Seduh</h1>
            <p class="page-subtitle">Arsip parameter seduh, rasio otomatis, tasting notes, dan resep kopi favoritmu.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('brew-logs.create') }}" class="btn btn-primary">+ Catat Seduhan</a>
        </div>
    </div>

    <form method="GET" action="{{ route('brew-logs.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="Cari biji, alat, grind, atau tasting notes..."
        >

        <select name="bean_id" class="form-select">
            <option value="">Semua Biji Kopi</option>
            @foreach ($beans as $beanOption)
                <option value="{{ $beanOption->id }}" {{ (string) request('bean_id') === (string) $beanOption->id ? 'selected' : '' }}>
                    {{ $beanOption->nama_kopi }} ({{ $beanOption->roastery }})
                </option>
            @endforeach
        </select>

        <select name="alat_seduh" class="form-select">
            <option value="">Semua Alat Seduh</option>
            @foreach ($brewMethods as $method)
                <option value="{{ $method }}" {{ request('alat_seduh') === $method ? 'selected' : '' }}>
                    {{ $method }}
                </option>
            @endforeach
        </select>

        <label class="checkbox-row" style="padding: 0 6px;">
            <input type="checkbox" name="favorite" value="1" {{ request()->boolean('favorite') ? 'checked' : '' }}>
            <span>Favorit saja</span>
        </label>

        <button type="submit" class="btn btn-secondary">Filter</button>
        @if (request()->hasAny(['search', 'bean_id', 'alat_seduh', 'favorite']))
            <a href="{{ route('brew-logs.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    @if ($brewLogs->isEmpty())
        <div class="empty-state">
            <h3>Belum ada jurnal seduh</h3>
            <p>Mulai catat resep seduh pertamamu — stok biji kopi akan otomatis berkurang sesuai dosis yang dipakai.</p>
            <a href="{{ route('brew-logs.create') }}" class="btn btn-primary">+ Catat Seduhan Pertama</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 42px; text-align: center;">★</th>
                        <th>Biji Kopi &amp; Tanggal</th>
                        <th>Alat &amp; Grind</th>
                        <th>Dose / Yield</th>
                        <th>Rasio</th>
                        <th>Waktu &amp; Suhu</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($brewLogs as $log)
                        <tr>
                            <td style="text-align: center;">
                                <form method="POST" action="{{ route('brew-logs.favorite', $log) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="fav-btn"
                                        title="{{ $log->is_favorite ? 'Hapus dari favorit' : 'Tandai favorit' }}"
                                        style="color: {{ $log->is_favorite ? 'var(--caramel-500)' : '#cfc0ae' }};"
                                    >
                                        ★
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('brew-logs.show', $log) }}" style="font-weight: 700; color: var(--ink-dark);">
                                    {{ $log->bean->nama_kopi ?? '-' }}
                                </a>
                                <div style="font-size: 0.78rem; color: var(--ink-muted); margin-top: 2px;">
                                    {{ $log->created_at->format('d M Y, H:i') }}
                                </div>
                                @if ($log->tasting_notes)
                                    <div style="font-size: 0.78rem; color: var(--ink-muted); font-style: italic; margin-top: 3px;">
                                        “{{ \Illuminate\Support\Str::limit($log->tasting_notes, 55) }}”
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-caramel">{{ $log->alat_seduh }}</span>
                                <div style="font-size: 0.78rem; color: var(--ink-muted); margin-top: 4px;">
                                    {{ $log->grind_size }}
                                </div>
                            </td>
                            <td class="mono">
                                {{ rtrim(rtrim(number_format($log->dose_gram, 1, '.', ''), '0'), '.') }}g &rarr;
                                {{ rtrim(rtrim(number_format($log->yield_gram, 1, '.', ''), '0'), '.') }}g
                            </td>
                            <td class="mono" style="font-weight: 700;">{{ $log->brew_ratio }}</td>
                            <td class="mono">
                                <div>{{ $log->waktu_format }}</div>
                                <div style="font-size: 0.76rem; color: var(--ink-muted);">
                                    {{ $log->suhu_air !== null ? $log->suhu_air.'°C' : '-' }}
                                </div>
                            </td>
                            <td>
                                <span class="stars">{{ str_repeat('★', $log->rating) }}<span class="star-empty">{{ str_repeat('★', 5 - $log->rating) }}</span></span>
                            </td>
                            <td>
                                <div class="action-row">
                                    <a href="{{ route('brew-logs.show', $log) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('brew-logs.edit', $log) }}" class="btn btn-ghost btn-sm">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('components.pagination', ['paginator' => $brewLogs])
    @endif
@endsection
