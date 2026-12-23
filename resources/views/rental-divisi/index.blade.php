@extends('layouts.app')
@section('title','Peminjaman Divisi')
@section('breadcrumb','Peminjaman Divisi')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PERPINDAHAN ASET INTERNAL</div><h1>Peminjaman Divisi</h1><p>Kelola peminjaman item dan accessories antar divisi dengan pencatatan stok.</p></div><a href="{{ route('rental-divisi.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Buat Peminjaman</a></section>
<section class="content-panel"><div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Kode Pinjaman</th><th>Asal</th><th>Peminjam</th><th>Item</th><th>Accessories</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
@forelse($loans as $loan)<tr><td><strong>{{ $loan->kode_pinjaman }}</strong></td><td>{{ $loan->sourceDivision?->name }}</td><td>{{ $loan->divisi?->name }}</td><td>{{ count($loan->item_id??[]) }}</td><td>{{ $loan->details->sum('qty') }}</td><td><span class="status-pill status-{{ $loan->status==='returned'?'received':($loan->status==='rejected'?'cancelled':'pending') }}">{{ ucfirst($loan->status) }}</span></td><td>{{ $loan->created_at->format('d/m/Y') }}</td><td><a href="{{ route('rental-divisi.show',$loan) }}" class="btn btn-sm btn-outline-primary">Detail</a></td></tr>@empty<tr><td colspan="8" class="text-center py-5">Belum ada peminjaman antar divisi.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $loans->links() }}</div></section>
@endsection
