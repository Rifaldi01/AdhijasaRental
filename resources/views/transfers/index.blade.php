@extends('layouts.app')
@section('title','Transfer Stok')
@section('breadcrumb','Transfer Stok')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PERPINDAHAN ASET</div><h1>Transfer Stok</h1><p>Kelola permintaan dan perpindahan item maupun accessories antar divisi.</p></div><a href="{{ route('transfers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Buat Transfer</a></section>
<section class="content-panel"><div class="panel-heading"><div><h2>Riwayat transfer</h2><p>{{ $transfers->total() }} transaksi</p></div></div>
<div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Nomor</th><th>Asal</th><th>Tujuan</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
@forelse($transfers as $transfer)<tr><td><strong>{{ $transfer->transfer_number }}</strong></td><td>{{ $transfer->sourceDivision?->name ?? $transfer->source_division_code ?? '—' }}</td><td>{{ $transfer->destinationDivision?->name ?? $transfer->destination_division_code ?? '—' }}</td><td><span class="status-pill status-{{ $transfer->status }}">{{ ucfirst($transfer->status) }}</span></td><td>{{ $transfer->created_at->format('d M Y') }}</td><td><a href="{{ route('transfers.show',$transfer) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a></td></tr>@empty<tr><td colspan="6" class="text-center py-5 text-muted">Belum ada transfer.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $transfers->links() }}</div></section>
@endsection
