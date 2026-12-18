@extends('layouts.app')

@section('title', 'Edit Biji Kopi')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Perbarui Inventaris</div>
            <h1 class="page-title">Edit: {{ $bean->nama_kopi }}</h1>
            <p class="page-subtitle">Sesuaikan informasi sangrai atau koreksi sisa stok biji kopi.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('beans.show', $bean) }}" class="btn btn-secondary">&larr; Kembali ke Detail</a>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('beans.update', $bean) }}">
            @csrf
            @method('PUT')

            @include('beans._form', ['bean' => $bean])

            <div class="form-actions">
                <a href="{{ route('beans.show', $bean) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
