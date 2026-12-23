@extends('layouts.app')
@section('title','Terima Service')
@section('breadcrumb','Data Service')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> LAYANAN PERBAIKAN</div><h1>Terima Service</h1><p>Catat customer, unit yang diservice, dan estimasi biaya.</p></div><a href="{{ route('services.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel p-4"><form method="POST" action="{{ route('services.store') }}">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Customer *</label><select name="customer_id" class="form-select" required><option value="">Pilih customer</option>@foreach($customers as $customer)<option value="{{ $customer->id }}">{{ $customer->name }} — {{ $customer->phone }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Nama item *</label><input name="item_name" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Nomor seri</label><input name="serial_number" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Jenis item / tipe *</label><input name="type" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Jenis service *</label><input name="service_type" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Tanggal service *</label><input type="date" name="date_service" class="form-control" value="{{ now()->format('Y-m-d') }}" required></div>
<div class="col-md-6"><label class="form-label">Tanggal invoice *</label><input type="date" name="invoice_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required></div>
<div class="col-md-6"><label class="form-label">Total invoice *</label><input type="number" min="0" name="total_invoice" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Pembayaran masuk *</label><input type="number" min="0" name="nominal_in" class="form-control" value="0" required></div>
<div class="col-md-4"><label class="form-label">Diskon</label><input type="number" min="0" name="discount" class="form-control" value="0"></div>
<div class="col-md-4"><label class="form-label">Biaya penggantian</label><input type="number" min="0" name="replacement_cost" class="form-control" value="0"></div>
<div class="col-md-4"><label class="form-label">Ongkir</label><input type="number" min="0" name="shipping_cost" class="form-control" value="0"></div>
<div class="col-12"><label class="form-label">Deskripsi keluhan *</label><textarea name="description" class="form-control" required></textarea></div>
</div><div class="text-end mt-4"><button class="btn btn-primary">Simpan Service</button></div></form></section>
@endsection
