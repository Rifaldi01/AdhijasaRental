@extends('layouts.app')
@section('title','Kendala Rental')
@section('breadcrumb','Kendala Rental')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PENGAWASAN OPERASIONAL</div><h1>Kendala Rental</h1><p>Daftar masalah barang, keterlambatan, dan tindak lanjut.</p></div></section>
<section class="content-panel"><div class="table-responsive"><table class="table activity-table"><thead><tr><th>Rental</th><th>Customer</th><th>Kendala</th><th>Status</th><th>Dilaporkan</th><th>Aksi</th></tr></thead><tbody>
@forelse($problems as $problem)<tr><td><a href="{{ route('rentals.show',$problem->rental) }}">{{ $problem->rental?->no_inv ?? '#'.$problem->rental_id }}</a></td><td>{{ $problem->rental?->customer?->name ?? '—' }}</td><td>{{ $problem->description }}</td><td><span class="status-pill {{ $problem->status==='resolved'?'status-received':'status-pending' }}">{{ ucfirst($problem->status) }}</span></td><td>{{ $problem->reporter?->name ?? 'System' }}</td><td>@if($problem->status==='open')<form method="POST" action="{{ route('problems.resolve',$problem) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Selesaikan</button></form>@endif</td></tr>@empty<tr><td colspan="6" class="text-center py-5">Belum ada kendala.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $problems->links() }}</div></section>
@endsection
