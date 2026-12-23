@extends('layouts.app')

@section('title', 'Data Rental')
@section('breadcrumb', 'Data Rental')

@section('content')
<section class="welcome-row">
    <div><div class="eyebrow"><span></span> OPERASIONAL</div><h1>Data Rental</h1><p>Kelola permintaan, persetujuan, dan pengembalian barang rental.</p></div>
    @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
        <a href="{{ route('rentals.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Buat Rental</a>
    @endif
</section>
<section class="content-panel">
    <div class="panel-heading"><div><h2>Daftar transaksi rental</h2><p>{{ $rentals->total() }} transaksi tercatat</p></div>
        <form method="GET" class="d-flex gap-2"><input class="form-control form-control-sm" name="q" value="{{ request('q') }}" placeholder="Cari invoice / customer"><button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button></form>
    </div>
    <div class="table-responsive"><table class="table activity-table align-middle mb-0">
        <thead><tr><th>Invoice</th><th>Customer</th><th>Periode</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
        @forelse($rentals as $rental)
            <tr>
                <td><strong>{{ $rental->no_inv }}</strong></td><td>{{ $rental->customer?->name ?? '—' }}</td>
                <td>{{ $rental->date_start?->format('d/m/Y') ?? '—' }} – {{ $rental->date_end?->format('d/m/Y') ?? '—' }}</td>
                <td>Rp {{ number_format((float) $rental->total_invoice, 0, ',', '.') }}</td>
                <td><span class="status-pill status-{{ [0=>'pending',1=>'approved',2=>'overdue',3=>'received'][$rental->status] ?? 'pending' }}">{{ [0=>'Menunggu',1=>'Aktif',2=>'Terlambat',3=>'Selesai'][$rental->status] ?? '—' }}</span></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('rentals.show', $rental) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                    @if($rental->status === 0 && auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                        <a href="{{ route('rentals.edit', $rental) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                        <form class="d-inline" method="POST" action="{{ route('rentals.destroy', $rental) }}" onsubmit="return confirm('Arsipkan permintaan rental?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-archive"></i></button></form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada transaksi rental.</td></tr>
        @endforelse
        </tbody>
    </table></div><div class="p-3">{{ $rentals->links() }}</div>
</section>
@endsection
