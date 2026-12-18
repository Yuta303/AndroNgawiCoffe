@extends('layouts.guest')

@section('title', 'Masuk Akun')

@section('content')
    <h2>Selamat Datang Kembali</h2>
    <p class="subtitle">Masuk untuk membuka stok biji kopi dan jurnal seduh. Gunakan Google untuk membagikan resep di forum.</p>

    <a href="{{ route('google.redirect') }}" class="btn btn-secondary" style="width: 100%; padding: 12px 16px; justify-content: center;">
        Lanjutkan dengan Google
    </a>

    @if ($errors->has('google'))
        <div class="alert alert-error" role="alert">
            <span>!</span>
            <div>{{ $errors->first('google') }}</div>
        </div>
    @endif

    <div style="display: flex; align-items: center; gap: 12px; margin: 18px 0; color: var(--ink-muted); font-size: 0.8rem;">
        <span style="height: 1px; flex: 1; background: var(--cream-border);"></span>
        atau masuk dengan email
        <span style="height: 1px; flex: 1; background: var(--cream-border);"></span>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" style="display: flex; flex-direction: column; gap: 16px;">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Alamat Email <span class="req">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control"
                placeholder="barista@androngawi.coffee"
                required
                autofocus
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
                placeholder="Masukkan kata sandi"
                required
            >
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <label class="checkbox-row">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px 16px; margin-top: 4px;">
            Masuk ke Jurnal Kopi
        </button>
    </form>

    <div class="auth-footer">
        <a href="{{ route('forum.index') }}">Lihat resep komunitas tanpa login</a>
        <br>
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
@endsection
