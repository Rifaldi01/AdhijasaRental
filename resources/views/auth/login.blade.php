@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth-wrap">
    <div class="auth-panel">
        <div class="auth-brand"><span class="auth-logo-wrap"><img src="{{ asset('logo/logo-adhijasa.png') }}" alt="Logo Adhijasa" class="auth-logo"></span><div><strong>ADHIJASA</strong><small>RENTAL MANAGEMENT</small></div></div>
        <div class="auth-heading"><span class="eyebrow"><span></span> WELCOME BACK</span><h1>Masuk ke akun Anda</h1><p>Kelola operasional rental dengan lebih terstruktur.</p></div>
        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf
            <div class="mb-3"><label for="email" class="form-label">Alamat email</label><div class="input-icon"><i class="bi bi-envelope"></i><input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@perusahaan.com"></div>@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><div class="d-flex justify-content-between"><label for="password" class="form-label">Password</label>@if(Route::has('password.request'))<a class="auth-link" href="{{ route('password.request') }}">Lupa password?</a>@endif</div><div class="input-icon"><i class="bi bi-lock"></i><input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Masukkan password"></div>@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
            <label class="remember-row"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> <span>Ingat saya di perangkat ini</span></label>
            <button type="submit" class="btn auth-submit">Masuk ke Dashboard <i class="bi bi-arrow-right"></i></button>
        </form>
        <div class="auth-security"><i class="bi bi-shield-lock"></i><span>Akses terlindungi dengan autentikasi akun.</span></div>
    </div>
    <div class="auth-visual"><div class="visual-orb orb-one"></div><div class="visual-orb orb-two"></div><div class="visual-content"><span class="visual-kicker">SMART RENTAL OPERATIONS</span><h2>Semua aset.<br>Dalam kendali.</h2><p>Satu platform untuk memantau perlengkapan, item berserial, dan perpindahan stok antar divisi.</p><div class="visual-feature"><span><i class="bi bi-check2"></i></span> Inventaris lebih terorganisir</div><div class="visual-feature"><span><i class="bi bi-check2"></i></span> Riwayat pergerakan tercatat</div><div class="visual-feature"><span><i class="bi bi-check2"></i></span> Siap terhubung antar sistem</div></div><div class="visual-footer">ADHIJASA RENTAL <span>•</span> INVENTORY PLATFORM</div></div>
</div>
@endsection
