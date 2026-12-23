@extends('layouts.app')
@section('title','Buat Maintenance')
@section('breadcrumb','Maintenance Item')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PERAWATAN ASET</div><h1>Buat Tiket Maintenance</h1><p>Item akan ditandai maintenance setelah tiket disimpan.</p></div><a href="{{ route('maintenances.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel p-4"><form method="POST" action="{{ route('maintenances.store') }}">@csrf
<div class="mb-3"><label class="form-label">Item *</label><select name="item_id" class="form-select" required><option value="">Pilih item</option>@foreach($items as $item)<option value="{{ $item->id }}">{{ $item->name }} — {{ $item->serial_number }} ({{ $item->status }})</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Keluhan / deskripsi *</label><textarea name="description" class="form-control" rows="4" required></textarea></div>
<div class="text-end"><button class="btn btn-primary">Simpan Tiket</button></div></form></section>
@endsection
