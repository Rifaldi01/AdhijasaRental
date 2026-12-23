@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('breadcrumb', 'Manajemen Pengguna')

@section('content')
<section class="welcome-row">
    <div>
        <div class="eyebrow"><span></span> PENGATURAN SISTEM</div>
        <h1>Manajemen Pengguna</h1>
        <p>Buat dan kelola akun staf serta hak akses aplikasi AdhijasaRental.</p>
    </div>
    <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Buat Akun</a>
</section>

<section class="content-panel">
    <div class="panel-heading flex-wrap gap-3">
        <div><h2>Daftar akun staf</h2><p>{{ $users->total() }} akun terdaftar · Akun Super Admin dilindungi</p></div>
        <form method="GET" action="{{ route('superadmin.users.index') }}" class="d-flex gap-2">
            <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama atau email..." aria-label="Cari pengguna">
            <button class="btn btn-outline-secondary btn-sm" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table activity-table align-middle mb-0">
            <thead><tr><th>Nama pengguna</th><th>Email</th><th>Role</th><th>Verifikasi email</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($users as $account)
                <tr>
                    <td><strong>{{ $account->name }}</strong></td>
                    <td>{{ $account->email }}</td>
                    <td><span class="role-chip">{{ $account->getRoleNames()->first() ?? 'Belum ada role' }}</span></td>
                    <td>
                        @if($account->email_verified_at)
                            <span class="status-pill status-received">Terverifikasi</span>
                        @else
                            <span class="status-pill status-pending">Menunggu verifikasi</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('superadmin.users.edit', $account) }}" class="btn btn-sm btn-light" title="Edit akun"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('superadmin.users.destroy', $account) }}" class="d-inline" onsubmit="return confirm('Hapus akun {{ addslashes($account->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus akun"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada akun staf. Gunakan tombol Buat Akun untuk menambahkan pengguna.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $users->links() }}</div>
</section>
@endsection
