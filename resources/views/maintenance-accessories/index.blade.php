@extends('layouts.app')
@section('title','Maintenance Accessories')
@section('breadcrumb','Maintenance Accessories')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PERAWATAN PERSEDIAAN</div><h1>Maintenance Accessories</h1><p>Stok yang sedang diperbaiki dikurangi sementara dari persediaan divisi.</p></div><a href="{{ route('maintenance-accessories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Catat Maintenance</a></section>
<section class="content-panel"><div class="table-responsive"><table class="table activity-table"><thead><tr><th>Accessories</th><th>Divisi</th><th>Qty</th><th>Keterangan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($records as $record)<tr><td>{{ $record->accessory?->name }}</td><td>{{ $record->division?->name }}</td><td>{{ $record->quantity }}</td><td>{{ $record->description }}</td><td>{{ ucfirst($record->status) }}</td><td>@if($record->status==='open')<form method="POST" action="{{ route('maintenance-accessories.complete',$record) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Selesaikan</button></form>@endif</td></tr>@empty<tr><td colspan="6" class="text-center py-5">Belum ada data maintenance accessories.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $records->links() }}</div></section>
@endsection
