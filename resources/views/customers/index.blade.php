@extends('layouts.app')

@section('title', 'Data Customer')
@section('breadcrumb', 'Data Customer')

@section('content')
<section class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><div class="eyebrow"><span></span> DATABASE PELANGGAN</div><h1 class="h2 fw-bold mb-1">Data Customer</h1><p class="text-secondary mb-0">Kelola identitas dan informasi pelanggan rental.</p></div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Customer</a>
</section>
<div class="content-panel">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5"><input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, nomor identitas, atau telepon..."></div>
        <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search me-1"></i> Cari</button></div>
        @if(request('search'))<div class="col-auto"><a href="{{ route('customers.index') }}" class="btn btn-light">Reset</a></div>@endif
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama Customer</th><th>No. Identitas</th><th>Telepon</th><th>WhatsApp</th><th>Alamat</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td class="fw-semibold">{{ $customer->name }}</td>
                    <td>{{ $customer->no_identity }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->phn ?: '—' }}</td>
                    <td class="text-truncate" style="max-width:220px">{{ $customer->addres }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-light" title="Detail"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="d-inline" onsubmit="return confirm('Arsipkan customer ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Arsipkan"><i class="bi bi-archive"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-5 text-secondary">Belum ada data customer.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2"><small class="text-secondary">Menampilkan {{ $customers->firstItem() ?? 0 }}–{{ $customers->lastItem() ?? 0 }} dari {{ $customers->total() }} customer</small>{{ $customers->links() }}</div>
</div>
@endsection
