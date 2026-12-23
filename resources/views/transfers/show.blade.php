@extends('layouts.app')
@section('title','Detail Transfer')
@section('breadcrumb','Transfer Stok')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PERPINDAHAN ASET</div><h1>{{ $transfer->transfer_number }}</h1><p>{{ $transfer->sourceDivision?->name ?? $transfer->source_division_code }} → {{ $transfer->destinationDivision?->name ?? $transfer->destination_division_code }}</p></div><a href="{{ route('transfers.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel p-4"><div class="mb-3"><span class="status-pill status-{{ $transfer->status }}">{{ ucfirst($transfer->status) }}</span><span class="text-muted small ms-2">{{ $transfer->created_at->format('d M Y H:i') }}</span></div>
<div class="table-responsive"><table class="table activity-table"><thead><tr><th>Jenis</th><th>Nama</th><th>Serial</th><th>Diminta</th><th>Dikirim</th><th>Diterima</th></tr></thead><tbody>
@foreach($transfer->details as $detail)<tr><td>{{ ucfirst($detail->item_type) }}</td><td>{{ $detail->item_name }}</td><td>{{ $detail->serial_number ?: '—' }}</td><td>{{ $detail->requested_quantity }}</td><td>{{ $detail->shipped_quantity }}</td><td>{{ $detail->received_quantity }}</td></tr>@endforeach
</tbody></table></div>
@if($transfer->notes)<p class="text-muted small">{{ $transfer->notes }}</p>@endif
<div class="d-flex flex-wrap gap-2 mt-4">
@if($transfer->status==='pending' && auth()->user()->hasAnyRole(['superAdmin','manager','admin']))
<form method="POST" action="{{ route('transfers.approve',$transfer) }}">@csrf @method('PATCH')<button class="btn btn-primary">Setujui</button></form>
<form method="POST" action="{{ route('transfers.reject',$transfer) }}">@csrf @method('PATCH')<button class="btn btn-outline-danger">Tolak</button></form>
@endif
@if($transfer->status==='approved')
<form method="POST" action="{{ route('transfers.ship',$transfer) }}">@csrf @method('PATCH')<button class="btn btn-primary">Konfirmasi Pengiriman</button></form>
@endif
@if($transfer->status==='shipped')
<form method="POST" action="{{ route('transfers.receive',$transfer) }}">@csrf @method('PATCH')<button class="btn btn-primary">Konfirmasi Penerimaan</button></form>
@endif
</div></section>
@endsection
