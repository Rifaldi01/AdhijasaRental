@extends('layouts.app')
@section('title','Riwayat Pergerakan Stok')
@section('breadcrumb','Riwayat Stok')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> AUDIT INVENTARIS</div><h1>Riwayat Pergerakan Stok</h1><p>Setiap stok masuk, keluar, rental, dan transfer tercatat beserta pelakunya.</p></div><a href="{{ route('accessories.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel"><div class="panel-heading"><div><h2>Log stok</h2><p>Catatan audit inventaris</p></div>
<form method="GET" class="d-flex flex-wrap gap-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm"><input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm"><select name="type" class="form-select form-select-sm"><option value="">Semua aktivitas</option>@foreach(['opening','adjustment_in','adjustment_out','rental_out','rental_return','transfer_out','transfer_in'] as $type)<option value="{{ $type }}" @selected(request('type')===$type)>{{ str_replace('_',' ',$type) }}</option>@endforeach</select><button class="btn btn-sm btn-outline-secondary">Filter</button></form></div>
<div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Waktu</th><th>Accessories</th><th>Divisi</th><th>Aktivitas</th><th>Qty</th><th>Sebelum</th><th>Sesudah</th><th>Petugas</th><th>Catatan</th></tr></thead><tbody>
@forelse($movements as $movement)<tr><td>{{ $movement->created_at->format('d/m/Y H:i') }}</td><td><strong>{{ $movement->accessory?->name ?? '—' }}</strong></td><td>{{ $movement->division?->name ?? 'Global' }}</td><td>{{ str_replace('_',' ',ucfirst($movement->movement_type)) }}</td><td>{{ $movement->quantity }}</td><td>{{ $movement->stock_before }}</td><td>{{ $movement->stock_after }}</td><td>{{ $movement->creator?->name ?? 'System' }}</td><td>{{ $movement->notes }}</td></tr>@empty<tr><td colspan="9" class="text-center py-5 text-muted">Belum ada riwayat stok.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $movements->links() }}</div></section>
@endsection
