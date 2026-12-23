@extends('layouts.app')
@section('title','Data Service')
@section('breadcrumb','Data Service')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> LAYANAN PERBAIKAN</div><h1>Data Service</h1><p>Kelola pekerjaan service customer, invoice, dan pembayaran.</p></div><a href="{{ route('services.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Terima Service</a></section>
<section class="content-panel"><div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Invoice</th><th>Customer</th><th>Item / Serial</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($services as $service)<tr><td><a href="{{ route('services.show',$service) }}"><strong>{{ $service->invoice_number }}</strong></a></td><td>{{ $service->customer?->name ?? $service->customer_name }}</td><td>{{ $service->item_name }}<small class="d-block text-muted">{{ $service->serial_number }}</small></td><td>{{ $service->date_service?->format('d/m/Y') }}</td><td>Rp {{ number_format($service->total_invoice,0,',','.') }}</td><td><span class="status-pill status-{{ $service->status==='completed'?'received':'pending' }}">{{ ucfirst(str_replace('_',' ',$service->status)) }}</span></td><td>
@if(!in_array($service->status,['completed','cancelled']))<form method="POST" action="{{ route('services.status',$service) }}" class="d-flex gap-1">@csrf @method('PATCH')<select name="status" class="form-select form-select-sm"><option value="in_progress">Proses</option><option value="completed">Selesai</option><option value="cancelled">Batal</option></select><button class="btn btn-sm btn-outline-primary">Update</button></form>@endif
</td></tr>@empty<tr><td colspan="7" class="text-center py-5 text-muted">Belum ada transaksi service.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $services->links() }}</div></section>
@endsection
