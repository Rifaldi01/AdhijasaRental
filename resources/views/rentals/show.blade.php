@extends('layouts.app')

@section('title', 'Detail Rental')
@section('breadcrumb', 'Data Rental')

@section('content')
<section class="welcome-row">
    <div><div class="eyebrow"><span></span> TRANSAKSI RENTAL</div><h1>{{ $rental->no_inv }}</h1><p>Detail permintaan rental, barang, dan informasi pembayaran.</p></div>
    <a href="{{ route('rentals.index') }}" class="btn btn-light">Kembali</a>
</section>
<section class="content-panel p-4">
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Persetujuan rental belum berhasil diproses.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">
        <div><div class="text-muted small">Customer</div><strong>{{ $rental->customer?->name ?? '—' }}</strong><div class="text-muted small">{{ $rental->customer?->phone }}</div></div>
        <div><div class="text-muted small">Divisi</div><strong>{{ $rental->division?->name ?? '—' }}</strong></div>
        <div><div class="text-muted small">Periode</div><strong>{{ $rental->date_start?->format('d M Y') }} – {{ $rental->date_end?->format('d M Y') }}</strong></div>
        <div><div class="text-muted small">Status</div><span class="status-pill status-{{ [0=>'pending',1=>'approved',2=>'overdue',3=>'received'][$rental->status] ?? 'pending' }}">{{ [0=>'Menunggu',1=>'Aktif',2=>'Terlambat',3=>'Selesai'][$rental->status] ?? '—' }}</span></div>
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
        <div class="d-flex gap-2 mt-4">
            @if(auth()->user()->hasAnyRole(['superAdmin','manager','admin']))
                <a href="{{ route('rentals.edit', $rental) }}" class="btn btn-outline-secondary">Edit</a>
            @endif
            @if(auth()->user()->hasAnyRole(['superAdmin','manager','admin','gudang']))
                <form method="POST" action="{{ route('rentals.approve', $rental) }}" onsubmit="return confirm('Setujui rental dan keluarkan stok?')">@csrf @method('PATCH')<button class="btn btn-primary">Setujui Rental</button></form>
            @endif
        </div>
    @elseif(in_array($rental->status, [1,2]) && auth()->user()->hasAnyRole(['superAdmin','manager','admin','gudang']))
        <form method="POST" action="{{ route('rentals.return', $rental) }}" onsubmit="return confirm('Konfirmasi seluruh item dan accessories telah kembali?')" class="mt-4">@csrf @method('PATCH')<button class="btn btn-primary">Proses Pengembalian</button></form>
    @endif
</section>
<div class="mt-4">
    <h2 class="h6 fw-bold">Riwayat pembayaran</h2>
    @php($paid = (int) $rental->nominal_in + (int) $rental->debts->sum('amount'))
    @php($balance = max(0, (int) $rental->total_invoice - $paid))
    <div class="row g-2 mb-3"><div class="col-md-4"><div class="metric-card"><div class="metric-top">Total tagihan</div><strong>Rp {{ number_format((int)$rental->total_invoice,0,',','.') }}</strong></div></div><div class="col-md-4"><div class="metric-card"><div class="metric-top">Sudah dibayar</div><strong>Rp {{ number_format($paid,0,',','.') }}</strong></div></div><div class="col-md-4"><div class="metric-card"><div class="metric-top">Sisa tagihan</div><strong>Rp {{ number_format($balance,0,',','.') }}</strong></div></div></div>
    <div class="table-responsive"><table class="table activity-table"><thead><tr><th>Tanggal</th><th>Jumlah</th><th>Bank</th><th>Penerima</th><th>Catatan</th><th></th></tr></thead><tbody>
    @forelse($rental->debts as $debt)<tr><td>{{ $debt->date_pay?->format('d/m/Y') }}</td><td>Rp {{ number_format($debt->amount,0,',','.') }}</td><td>{{ $debt->bank?->name ?? '—' }}</td><td>{{ $debt->recipient ?? '—' }}</td><td>{{ $debt->description }}</td><td><form method="POST" action="{{ route('rentals.debts.destroy',[$rental,$debt]) }}" onsubmit="return confirm('Hapus pembayaran ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td></tr>@empty<tr><td colspan="6">Belum ada pembayaran cicilan.</td></tr>@endforelse
    </tbody></table></div>
    @if($balance > 0)
    <form method="POST" action="{{ route('rentals.debts.store',$rental) }}" class="border rounded p-3 mt-3">@csrf
        <h3 class="h6 fw-bold">Catat pembayaran</h3><div class="row g-2"><div class="col-md-3"><input type="number" name="amount" min="1" max="{{ $balance }}" class="form-control" placeholder="Jumlah pembayaran" required></div><div class="col-md-3"><select name="bank_id" class="form-select"><option value="">Pilih bank</option>@foreach($banks as $bank)<option value="{{ $bank->id }}">{{ $bank->name }}</option>@endforeach</select></div><div class="col-md-2"><input type="date" name="date_pay" class="form-control" value="{{ now()->format('Y-m-d') }}" required></div><div class="col-md-2"><input name="recipient" class="form-control" placeholder="Penerima"></div><div class="col-md-2"><input name="description" class="form-control" placeholder="Catatan"></div><div class="col-12 text-end"><button class="btn btn-primary btn-sm">Simpan Pembayaran</button></div></div>
    </form>
    @endif
</div>

<div class="mt-4">
    <h2 class="h6 fw-bold">Kendala / masalah rental</h2>
    <div class="table-responsive"><table class="table activity-table"><thead><tr><th>Kendala</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
    @forelse($rental->problems as $problem)<tr><td>{{ $problem->description }}</td><td>{{ ucfirst($problem->status) }}</td><td>{{ $problem->created_at->format('d/m/Y H:i') }}</td><td>@if($problem->status==='open')<form method="POST" action="{{ route('problems.resolve',$problem) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Selesaikan</button></form>@endif</td></tr>@empty<tr><td colspan="4">Belum ada kendala tercatat.</td></tr>@endforelse
    </tbody></table></div>
    <form method="POST" action="{{ route('rentals.problems.store',$rental) }}" class="border rounded p-3 mt-3">@csrf
        <label class="form-label">Catat kendala baru</label><textarea name="description" class="form-control mb-2" required placeholder="Jelaskan kendala atau kondisi barang"></textarea><button class="btn btn-outline-primary btn-sm">Simpan Kendala</button>
    </form>
</div>

@endsection
