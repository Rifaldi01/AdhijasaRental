@extends('layouts.app')
@section('title','Maintenance Item')
@section('breadcrumb','Maintenance Item')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PERAWATAN ASET</div><h1>Maintenance Item</h1><p>Catat kerusakan, proses perbaikan, dan status kesiapan item.</p></div><a href="{{ route('maintenances.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Buat Tiket</a></section>
<section class="content-panel"><div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Item</th><th>Serial</th><th>Keluhan</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead><tbody>
@forelse($maintenances as $maintenance)<tr><td><strong>{{ $maintenance->item?->name ?? '—' }}</strong></td><td>{{ $maintenance->item?->serial_number }}</td><td>{{ $maintenance->description }}</td><td><span class="status-pill status-{{ $maintenance->status==='completed'?'received':'pending' }}">{{ str_replace('_',' ',ucfirst($maintenance->status)) }}</span></td><td>{{ $maintenance->created_at->format('d/m/Y') }}</td><td class="text-nowrap">
@if($maintenance->status==='open')<form class="d-inline" method="POST" action="{{ route('maintenances.start',$maintenance) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Mulai</button></form>@endif
@if(in_array($maintenance->status,['open','in_progress']))<form class="d-inline" method="POST" action="{{ route('maintenances.complete',$maintenance) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-light">Selesai</button></form>@endif
</td></tr>@empty<tr><td colspan="6" class="text-center py-5 text-muted">Belum ada tiket maintenance.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $maintenances->links() }}</div></section>
@endsection
