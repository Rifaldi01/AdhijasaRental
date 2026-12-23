@extends('layouts.app')
@php($editing=$accessory->exists)
@section('title',$editing?'Edit Accessories':'Tambah Accessories')
@section('breadcrumb','Data Accessories')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> INVENTARIS</div><h1>{{ $editing?'Edit Accessories':'Tambah Accessories' }}</h1><p>Kelola identitas dan batas minimum stok.</p></div><a href="{{ route('accessories.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel p-4">
<form method="POST" action="{{ $editing?route('accessories.update',$accessory):route('accessories.store') }}">@csrf @if($editing)@method('PUT')@endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Kode *</label><input name="code" class="form-control" required value="{{ old('code',$accessory->code) }}"></div>
<div class="col-md-6"><label class="form-label">Nama *</label><input name="name" class="form-control" required value="{{ old('name',$accessory->name) }}"></div>
<div class="col-md-4"><label class="form-label">Satuan *</label><input name="unit" class="form-control" required value="{{ old('unit',$accessory->unit??'pcs') }}"></div>
@if(!$editing)<div class="col-md-4"><label class="form-label">Stok awal *</label><input type="number" min="0" name="stock" class="form-control" required value="{{ old('stock',0) }}"></div>@endif
@if(!$editing)<div class="col-md-4"><label class="form-label">Divisi stok awal *</label><select name="division_id" class="form-select" required><option value="">Pilih divisi</option>@foreach($divisions as $division)<option value="{{ $division->id }}">{{ $division->name }}</option>@endforeach</select></div>@endif
<div class="col-md-4"><label class="form-label">Minimum stok *</label><input type="number" min="0" name="minimum_stock" class="form-control" required value="{{ old('minimum_stock',$accessory->minimum_stock??0) }}"></div>
<div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description',$accessory->description) }}</textarea></div>
@if($editing)<div class="col-md-4"><label class="form-label">Status</label><select name="is_active" class="form-select"><option value="1" @selected($accessory->is_active)>Aktif</option><option value="0" @selected(!$accessory->is_active)>Nonaktif</option></select></div>@endif
</div><div class="d-flex justify-content-end mt-4"><button class="btn btn-primary">Simpan</button></div></form>
@if($editing)<hr class="my-4"><h2 class="h6 fw-bold">Penyesuaian stok</h2><form method="POST" action="{{ route('accessories.stock',$accessory) }}">@csrf @method('PATCH')<div class="row g-2"><div class="col-md-3"><select name="division_id" class="form-select" required><option value="">Pilih divisi</option>@foreach($divisions as $division)<option value="{{ $division->id }}">{{ $division->name }}</option>@endforeach</select></div><div class="col-md-3"><select name="direction" class="form-select"><option value="in">Stok masuk</option><option value="out">Stok keluar</option></select></div><div class="col-md-2"><input type="number" min="1" name="quantity" class="form-control" placeholder="Jumlah" required></div><div class="col-md-5"><input name="notes" class="form-control" placeholder="Alasan penyesuaian" required></div><div class="col-md-2"><button class="btn btn-outline-primary w-100">Proses</button></div></div></form>@endif
</section>
@endsection
