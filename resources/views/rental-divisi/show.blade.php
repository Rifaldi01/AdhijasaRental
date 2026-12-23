@extends('layouts.app')
@section('title','Detail Peminjaman Divisi')
@section('breadcrumb','Peminjaman Divisi')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> DETAIL PEMINJAMAN</div><h1>{{ $loan->kode_pinjaman }}</h1><p>{{ $loan->sourceDivision?->name }} → {{ $loan->divisi?->name }}</p></div><a href="{{ route('rental-divisi.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel p-4"><div class="d-flex justify-content-between align-items-center mb-3"><div><span class="status-pill status-{{ $loan->status==='returned'?'received':($loan->status==='rejected'?'cancelled':'pending') }}">{{ ucfirst($loan->status) }}</span><p class="text-muted small mt-2 mb-0">{{ $loan->description }}</p></div><div class="d-flex gap-2">
@if($loan->status==='pending')<form method="POST" action="{{ route('rental-divisi.approve',$loan) }}">@csrf @method('PATCH')<button class="btn btn-success">Setujui</button></form><form method="POST" action="{{ route('rental-divisi.reject',$loan) }}">@csrf @method('PATCH')<button class="btn btn-outline-danger">Tolak</button></form>@endif
@if($loan->status==='approved')<form method="POST" action="{{ route('rental-divisi.dispatch',$loan) }}">@csrf @method('PATCH')<button class="btn btn-primary">Kirim Aset</button></form>@endif
@if($loan->status==='active')<form method="POST" action="{{ route('rental-divisi.return',$loan) }}" onsubmit="return confirm('Proses pengembalian seluruh aset?')">@csrf @method('PATCH')<button class="btn btn-primary">Terima Pengembalian</button></form>@endif
</div></div>
<h2 class="h6 fw-bold">Item</h2><div class="table-responsive mb-4"><table class="table activity-table"><thead><tr><th>Nama</th><th>Nomor Seri</th><th>Kondisi</th><th>Status</th></tr></thead><tbody>@forelse($items as $item)<tr><td>{{ $item->name }}</td><td>{{ $item->serial_number }}</td><td>{{ $item->condition }}</td><td>{{ $item->status }}</td></tr>@empty<tr><td colspan="4">Tidak ada item.</td></tr>@endforelse</tbody></table></div>
<h2 class="h6 fw-bold">Accessories</h2><div class="table-responsive"><table class="table activity-table"><thead><tr><th>Accessories</th><th>Kode</th><th>Qty</th><th>Qty kembali</th><th>Status</th></tr></thead><tbody>@forelse($loan->details as $detail)<tr><td>{{ $detail->accessory?->name }}</td><td>{{ $detail->accessory?->code }}</td><td>{{ $detail->qty }}</td><td>{{ $detail->returned_qty }}</td><td>{{ ucfirst($detail->status) }}</td></tr>@empty<tr><td colspan="5">Tidak ada accessories.</td></tr>@endforelse</tbody></table></div>
</section>
@endsection
