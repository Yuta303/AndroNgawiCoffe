@extends('layouts.app')

@section('title', 'Edit Jurnal Seduh')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Perbarui Catatan</div>
            <h1 class="page-title">Edit Jurnal Seduh</h1>
            <p class="page-subtitle">Perubahan dosis atau biji kopi akan otomatis menyesuaikan kembali sisa stok.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('brew-logs.show', $brewLog) }}" class="btn btn-secondary">&larr; Kembali ke Detail</a>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('brew-logs.update', $brewLog) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('brew_logs._form', ['brewLog' => $brewLog])

            <div class="form-actions">
                <a href="{{ route('brew-logs.show', $brewLog) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
