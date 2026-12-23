@extends('layouts.app')

@section('title', 'Detail Rental')
@section('breadcrumb', 'Data Rental')

@section('content')
<section class="welcome-row">
    <div><div class="eyebrow"><span></span> TRANSAKSI RENTAL</div><h1>{{ $rental->no_inv }}</h1><p>Detail permintaan rental, barang, dan informasi pembayaran.</p></div>
    <a href="{{ route('rentals.index') }}" class="btn btn-light">Kembali</a>
</section>
<section class="content-panel p-4">
    <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">
        <div><div class="text-muted small">Customer</div><strong>{{ $rental->customer?->name ?? '—' }}</strong><div class="text-muted small">{{ $rental->customer?->phone }}</div></div>
        <div><div class="text-muted small">Divisi</div><strong>{{ $rental->division?->name ?? '—' }}</strong></div>
        <div><div class="text-muted small">Periode</div><strong>{{ $rental->date_start?->format('d M Y') }} – {{ $rental->date_end?->format('d M Y') }}</strong></div>
        <div><div class="text-muted small">Status</div><span class="status-pill status-{{ [0=>'pending',1=>'approved',2=>'rejected',3=>'received'][$rental->status] ?? 'pending' }}">{{ [0=>'Menunggu',1=>'Aktif',2=>'Terlambat',3=>'Selesai'][$rental->status] ?? '—' }}</span></div>
        <div><div class="text-muted small">Total invoice</div><strong>Rp {{ number_format((float) $rental->total_invoice, 0, ',', '.') }}</strong></div>
    </div>
    <h2 class="h6 fw-bold">Item yang dirental</h2>
    <div class="table-responsive"><table class="table activity-table"><thead><tr><th>Nama item</th><th>Serial number</th><th>Status item</th></tr></thead><tbody>
        @foreach($rentalItems as $item)<tr><td>{{ $item->name }}</td><td>{{ $item->serial_number }}</td><td>{{ ucfirst($item->status) }}</td></tr>@endforeach
    </tbody></table></div>
    <h2 class="h6 fw-bold mt-4">Accessories</h2>
    <div class="table-responsive"><table class="table activity-table"><thead><tr><th>Nama</th><th>Jumlah</th></tr></thead><tbody>
        @forelse($rental->accessories as $accessory)<tr><td>{{ $accessory->name }}</td><td>{{ $accessory->pivot->quantity }} {{ $accessory->unit }}</td></tr>@empty<tr><td colspan="2">Tidak ada accessories.</td></tr>@endforelse
    </tbody></table></div>
    @if($rental->status === 0)
        <div class="d-flex gap-2 mt-4"><a href="{{ route('rentals.edit', $rental) }}" class="btn btn-outline-secondary">Edit</a>
            @if(auth()->user()->hasAnyRole(['superAdmin','manager','admin']))
                <form method="POST" action="{{ route('rentals.approve', $rental) }}" onsubmit="return confirm('Setujui rental dan keluarkan stok?')">@csrf @method('PATCH')<button class="btn btn-primary">Setujui Rental</button></form>
            @endif
        </div>
    @elseif(in_array($rental->status, [1,2]) && auth()->user()->hasAnyRole(['superAdmin','manager','admin']))
        <form method="POST" action="{{ route('rentals.return', $rental) }}" onsubmit="return confirm('Konfirmasi seluruh item dan accessories telah kembali?')" class="mt-4">@csrf @method('PATCH')<button class="btn btn-primary">Proses Pengembalian</button></form>
    @endif
</section>
@endsection
