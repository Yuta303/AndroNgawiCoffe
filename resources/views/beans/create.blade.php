@extends('layouts.app')

@section('title', 'Tambah Biji Kopi')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Stok Biji Kopi</div>
            <h1 class="page-title">Tambah Biji Kopi Baru</h1>
            <p class="page-subtitle">Masukkan detail single origin atau blend baru ke inventaris Androngawi Coffee.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('beans.index') }}" class="btn btn-secondary">&larr; Kembali</a>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('beans.store') }}">
            @csrf

            @include('beans._form')

            <div class="form-actions">
                <a href="{{ route('beans.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Biji Kopi</button>
            </div>
        </form>
    </div>
@endsection
