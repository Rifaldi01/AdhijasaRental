@extends('layouts.app')

@section('title', 'Detail Customer')
@section('breadcrumb', 'Detail Customer')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div><div class="eyebrow"><span></span> DATABASE PELANGGAN</div><h1 class="h2 fw-bold mb-1">{{ $customer->name }}</h1><p class="text-secondary mb-0">Detail identitas, kontak, dan poin pelanggan.</p></div>
    <div class="d-flex gap-2"><a href="{{ route('customers.index') }}" class="btn btn-light">Kembali</a><a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a></div>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6"><div class="content-panel h-100"><h2 class="h6 fw-bold mb-3">Informasi Customer</h2><dl class="row mb-0"><dt class="col-sm-4 text-secondary fw-normal">Nama</dt><dd class="col-sm-8 fw-semibold">{{ $customer->name }}</dd><dt class="col-sm-4 text-secondary fw-normal">No. Identitas</dt><dd class="col-sm-8">{{ $customer->no_identity }}</dd><dt class="col-sm-4 text-secondary fw-normal">Telepon</dt><dd class="col-sm-8">{{ $customer->phone }}</dd><dt class="col-sm-4 text-secondary fw-normal">WhatsApp</dt><dd class="col-sm-8">{{ $customer->phn ?: '—' }}</dd><dt class="col-sm-4 text-secondary fw-normal">Alamat</dt><dd class="col-sm-8">{{ $customer->addres }}</dd></dl></div></div>
    <div class="col-md-6"><div class="content-panel h-100"><h2 class="h6 fw-bold mb-3">Poin Customer</h2><div class="d-flex gap-3"><div class="rounded-3 bg-light p-3 flex-fill"><small class="text-secondary d-block">Poin Rental</small><strong class="fs-3">{{ number_format($customer->point_rental) }}</strong></div><div class="rounded-3 bg-light p-3 flex-fill"><small class="text-secondary d-block">Poin Service</small><strong class="fs-3">{{ number_format($customer->point_service) }}</strong></div></div></div></div>
</div>
<div class="content-panel"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h6 fw-bold mb-0">Foto Identitas</h2><span class="text-secondary small">{{ count($customer->image ?? []) }} foto</span></div>
    @if(empty($customer->image))<p class="text-secondary mb-0">Belum ada foto identitas yang diunggah.</p>@else
    <div class="row g-3">@foreach($customer->image as $path)<div class="col-6 col-md-3"><div class="border rounded-3 p-2"><a href="{{ Storage::disk('public')->url($path) }}" target="_blank"><img src="{{ Storage::disk('public')->url($path) }}" alt="Foto identitas {{ $customer->name }}" class="img-fluid rounded-2 w-100" style="height:170px;object-fit:cover"></a><form method="POST" action="{{ route('customers.images.destroy', [$customer, 'image' => $path]) }}" class="mt-2" onsubmit="return confirm('Hapus foto identitas ini?')">@csrf @method('DELETE')<input type="hidden" name="image" value="{{ $path }}"><button class="btn btn-sm btn-outline-danger w-100">Hapus Foto</button></form></div></div>@endforeach</div>
    @endif
</div>
@endsection
