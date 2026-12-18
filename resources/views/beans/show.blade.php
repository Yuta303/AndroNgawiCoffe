@extends('layouts.app')

@section('title', $bean->nama_kopi)

@section('content')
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

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Detail Biji Kopi</div>
            <h1 class="page-title">{{ $bean->nama_kopi }}</h1>
            <p class="page-subtitle">{{ $bean->roastery }} &middot; {{ $bean->origin ?: 'Origin tidak dicatat' }}</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('beans.index') }}" class="btn btn-secondary">&larr; Daftar Biji</a>
            <a href="{{ route('brew-logs.create', ['bean_id' => $bean->id]) }}" class="btn btn-accent">+ Catat Seduhan</a>
            <a href="{{ route('beans.edit', $bean) }}" class="btn btn-primary">Edit</a>
            <form method="POST" action="{{ route('beans.destroy', $bean) }}" onsubmit="return confirm('Yakin ingin menghapus biji kopi ini beserta seluruh jurnal seduhannya?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>

    <div class="card" style="margin-bottom: 22px;">
        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px;">
            <span class="badge {{ $bean->status === 'aktif' ? 'badge-sage' : 'badge-terracotta' }}">
                Status: {{ ucfirst($bean->status) }}
            </span>
            <span class="badge {{ $degassingBadge }}">
                Degassing: H+{{ $bean->umur_degassing_hari }} ({{ $bean->degassing_label }})
            </span>
            <span class="badge badge-caramel">{{ $bean->roast_level }}</span>
            @if ($bean->proses)
                <span class="badge badge-slate">{{ $bean->proses }}</span>
            @endif
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Tanggal Sangrai</div>
                <div class="detail-value">{{ $bean->roast_date->format('d M Y') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Berat Awal</div>
                <div class="detail-value mono">{{ rtrim(rtrim(number_format($bean->berat_awal_gram, 1, '.', ''), '0'), '.') }} gram</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Sisa Stok Saat Ini</div>
                <div class="detail-value mono">{{ rtrim(rtrim(number_format($bean->sisa_gram, 1, '.', ''), '0'), '.') }} gram ({{ $pct }}%)</div>
            </div>
        </div>

        <div style="margin-top: 16px;">
            <div class="stock-bar-wrap" style="height: 10px;">
                <div class="stock-bar-fill {{ $pct <= 20 ? 'low' : '' }}" style="width: {{ $pct }}%;"></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Riwayat Seduhan Biji Ini ({{ $brewLogs->total() }})</h2>
            <a href="{{ route('brew-logs.create', ['bean_id' => $bean->id]) }}" class="btn btn-secondary btn-sm">+ Seduh Sekarang</a>
        </div>

        @if ($brewLogs->isEmpty())
            <div class="empty-state" style="padding: 28px 16px;">
                <h3>Belum ada riwayat seduhan</h3>
                <p>Mulai catat resep pertama untuk {{ $bean->nama_kopi }}.</p>
                <a href="{{ route('brew-logs.create', ['bean_id' => $bean->id]) }}" class="btn btn-accent btn-sm">Catat Seduhan</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Alat &amp; Grind</th>
                            <th>Dose / Yield</th>
                            <th>Rasio</th>
                            <th>Waktu</th>
                            <th>Rating</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($brewLogs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    <strong>{{ $log->alat_seduh }}</strong>
                                    <div style="font-size: 0.78rem; color: var(--ink-muted);">{{ $log->grind_size }}</div>
                                </td>
                                <td class="mono">
                                    {{ rtrim(rtrim(number_format($log->dose_gram, 1, '.', ''), '0'), '.') }}g &rarr; {{ rtrim(rtrim(number_format($log->yield_gram, 1, '.', ''), '0'), '.') }}g
                                </td>
                                <td class="mono"><span class="badge badge-caramel">{{ $log->brew_ratio }}</span></td>
                                <td class="mono">{{ $log->waktu_format }}</td>
                                <td>
                                    <span class="stars">{{ str_repeat('★', $log->rating) }}<span class="star-empty">{{ str_repeat('★', 5 - $log->rating) }}</span></span>
                                </td>
                                <td>
                                    <a href="{{ route('brew-logs.show', $log) }}" class="btn btn-secondary btn-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('components.pagination', ['paginator' => $brewLogs])
        @endif
    </div>
@endsection
