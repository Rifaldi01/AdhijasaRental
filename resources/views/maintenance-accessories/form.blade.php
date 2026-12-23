@extends('layouts.app')
@section('title','Catat Maintenance Accessories')
@section('breadcrumb','Maintenance Accessories')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PERAWATAN PERSEDIAAN</div><h1>Catat Maintenance Accessories</h1><p>Jumlah stok akan dikurangi dari divisi yang dipilih.</p></div><a href="{{ route('maintenance-accessories.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel p-4"><form method="POST" action="{{ route('maintenance-accessories.store') }}">@csrf
<div class="row g-3"><div class="col-md-6"><label class="form-label">Accessories *</label><select name="accessory_id" class="form-select" required><option value="">Pilih accessories</option>@foreach($accessories as $a)<option value="{{ $a->id }}">{{ $a->name }} (stok total {{ $a->stock }})</option>@endforeach</select></div><div class="col-md-6"><label class="form-label">Divisi *</label><select name="division_id" class="form-select" required><option value="">Pilih divisi</option>@foreach($divisions as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div><div class="col-md-4"><label class="form-label">Jumlah *</label><input type="number" min="1" name="quantity" class="form-control" required></div><div class="col-12"><label class="form-label">Keterangan</label><textarea name="description" class="form-control"></textarea></div></div><div class="text-end mt-4"><button class="btn btn-primary">Simpan</button></div></form></section>
@endsection
