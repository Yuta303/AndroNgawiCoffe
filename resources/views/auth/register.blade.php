@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <h2>Buat Akun Baru</h2>
    <p class="subtitle">Mulai dokumentasikan koleksi biji kopi dan resep seduhan terbaikmu.</p>

    <form method="POST" action="{{ route('register.store') }}" style="display: flex; flex-direction: column; gap: 14px;">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap <span class="req">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                class="form-control"
                placeholder="Contoh: Raka Pratama"
                required
                autofocus
            >
            @error('name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Alamat Email <span class="req">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control"
                placeholder="nama@email.com"
                required
            >
            @error('email')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Kata Sandi <span class="req">*</span></label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Minimal 6 karakter"
                required
            >
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi <span class="req">*</span></label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                placeholder="Ulangi kata sandi"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px 16px; margin-top: 6px;">
            Daftar &amp; Mulai Menyeduh
        </button>
    </form>

    <div class="auth-footer">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
@endsection
