@extends('layouts.app')
@php($editing=$item->exists)
@section('title',$editing?'Edit Item':'Tambah Item')
@section('breadcrumb','Data Item')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> INVENTARIS ASET</div><h1>{{ $editing?'Edit Item':'Tambah Item' }}</h1><p>Nomor seri wajib unik untuk setiap unit barang.</p></div><a href="{{ route('items.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel p-4"><form method="POST" enctype="multipart/form-data" action="{{ $editing?route('items.update',$item):route('items.store') }}">@csrf @if($editing)@method('PUT')@endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Kode aset *</label><input name="asset_code" class="form-control" required value="{{ old('asset_code',$item->asset_code) }}"></div>
<div class="col-md-6"><label class="form-label">Nama item *</label><input name="name" class="form-control" required value="{{ old('name',$item->name) }}"></div>
<div class="col-md-6"><label class="form-label">Nomor seri *</label><input name="serial_number" class="form-control" required value="{{ old('serial_number',$item->serial_number) }}"></div>
<div class="col-md-6"><label class="form-label">Kategori</label><select name="category_id" class="form-select"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$item->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Divisi</label><select name="division_id" class="form-select"><option value="">Belum ditentukan</option>@foreach($divisions as $division)<option value="{{ $division->id }}" @selected(old('division_id',$item->division_id)==$division->id)>{{ $division->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Kondisi</label><select name="condition" class="form-select">@foreach(['good'=>'Baik','minor_damage'=>'Rusak ringan','damaged'=>'Rusak'] as $key=>$label)<option value="{{ $key }}" @selected(old('condition',$item->condition??'good')===$key)>{{ $label }}</option>@endforeach</select></div>
@if($editing)<div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['available'=>'Tersedia','maintenance'=>'Maintenance','retired'=>'Tidak digunakan'] as $key=>$label)<option value="{{ $key }}" @selected($item->status===$key)>{{ $label }}</option>@endforeach</select></div>@endif
<div class="col-12"><label class="form-label">Foto item</label><input type="file" name="image" class="form-control" accept="image/*"></div>
<div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description',$item->description) }}</textarea></div>
</div><div class="d-flex justify-content-end mt-4"><button class="btn btn-primary">Simpan Item</button></div></form></section>
@endsection
