@extends('layouts.app')

@php($editing = $user->exists)
@section('title', $editing ? 'Edit Akun' : 'Buat Akun')
@section('breadcrumb', 'Manajemen Pengguna')

@section('content')
<section class="welcome-row">
    <div>
        <div class="eyebrow"><span></span> PENGATURAN SISTEM</div>
        <h1>{{ $editing ? 'Edit Akun Pengguna' : 'Buat Akun Pengguna' }}</h1>
        <p>{{ $editing ? 'Perbarui identitas, role, atau password pengguna.' : 'Tambahkan akun staf dan tentukan hak aksesnya.' }}</p>
    </div>
    <a href="{{ route('superadmin.users.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</section>

<section class="content-panel p-4">
    <form method="POST" action="{{ $editing ? route('superadmin.users.update', $user) : route('superadmin.users.store') }}">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama lengkap <span class="text-danger">*</span></label>
                <input name="name" class="form-control" value="{{ old('name', $user->name) }}" required maxlength="160" autocomplete="name">
                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Alamat email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Role / Hak akses <span class="text-danger">*</span></label>
                <select name="role" class="form-select" required>
                    <option value="">Pilih role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" @selected(old('role', $currentRole ?? '') === $role)>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
                <div class="form-text">Super Admin hanya dapat dibuat melalui proses instalasi awal.</div>
                @error('role')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Password {{ $editing ? '(kosongkan jika tidak diubah)' : '*' }}</label>
                <input type="password" name="password" class="form-control" {{ $editing ? '' : 'required' }} minlength="8" autocomplete="new-password">
                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Konfirmasi password {{ $editing ? '' : '*' }}</label>
                <input type="password" name="password_confirmation" class="form-control" {{ $editing ? '' : 'required' }} minlength="8" autocomplete="new-password">
            </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
            <p class="text-muted small mb-0"><i class="bi bi-envelope-check me-1"></i> Pengguna baru wajib memverifikasi email sebelum login.</p>
            <div class="d-flex gap-2">
                <a href="{{ route('superadmin.users.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i> {{ $editing ? 'Simpan Perubahan' : 'Buat Akun' }}</button>
            </div>
        </div>
    </form>
</section>
@endsection
