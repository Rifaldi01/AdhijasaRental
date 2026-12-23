@extends('layouts.app')

@section('title', 'Data Customer')
@section('breadcrumb', 'Data Customer')

@section('content')
<section class="welcome-row">
    <div>
        <div class="eyebrow"><span></span> MASTER DATA</div>
        <h1>Data Customer</h1>
        <p>Kelola identitas customer dan informasi kontak untuk transaksi rental.</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Customer</a>
</section>

<section class="content-panel">
    <div class="panel-heading">
        <div><h2>Daftar customer</h2><p>{{ $customers->total() }} data terdaftar</p></div>
        <form method="GET" action="{{ route('customers.index') }}" class="d-flex gap-2">
            <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama, NIK, telepon..." aria-label="Cari customer">
            <button class="btn btn-outline-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table activity-table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Nomor Identitas</th><th>Telepon</th><th>WhatsApp</th><th>Alamat</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td><strong>{{ $customer->name }}</strong></td>
                    <td>{{ $customer->no_identity }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->phn ?: '—' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($customer->addres, 45) }}</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="{{ route('customers.show', $customer) }}" title="Detail"><i class="bi bi-eye"></i></a>
                        <a class="btn btn-sm btn-light" href="{{ route('customers.edit', $customer) }}" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form class="d-inline" method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Arsipkan customer ini?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" type="submit" title="Arsipkan"><i class="bi bi-archive"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data customer.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $customers->links() }}</div>
</section>
@endsection
