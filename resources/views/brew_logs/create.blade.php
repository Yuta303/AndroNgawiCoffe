@extends('layouts.app')

@section('title', 'Catat Seduhan Baru')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Jurnal Seduh</div>
            <h1 class="page-title">Catat Seduhan Baru</h1>
            <p class="page-subtitle">Dokumentasikan parameter ekstraksi — sisa stok biji kopi akan otomatis berkurang.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('brew-logs.index') }}" class="btn btn-secondary">&larr; Kembali</a>
        </div>
    </div>

    @if ($beans->isEmpty())
        <div class="empty-state">
            <h3>Stok biji kopi masih kosong</h3>
            <p>Tambahkan minimal satu biji kopi terlebih dahulu sebelum mencatat jurnal seduh.</p>
            <a href="{{ route('beans.create') }}" class="btn btn-primary">+ Tambah Biji Kopi</a>
        </div>
    @else
        <div class="card">
            <form method="POST" action="{{ route('brew-logs.store') }}" enctype="multipart/form-data">
                @csrf

                @include('brew_logs._form')

                <div class="form-actions">
                    <a href="{{ route('brew-logs.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Jurnal Seduh</button>
                </div>
            </form>
        </div>
    @endif
@endsection
