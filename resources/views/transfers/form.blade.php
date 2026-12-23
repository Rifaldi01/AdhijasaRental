@extends('layouts.app')
@section('title','Buat Transfer')
@section('breadcrumb','Transfer Stok')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PERPINDAHAN ASET</div><h1>Buat Permintaan Transfer</h1><p>Pilih divisi asal, tujuan, dan barang yang akan dipindahkan.</p></div><a href="{{ route('transfers.index') }}" class="btn btn-light">Kembali</a></section>
<section class="content-panel p-4"><form method="POST" action="{{ route('transfers.store') }}">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Divisi asal *</label><select name="source_division_id" class="form-select" required><option value="">Pilih asal</option>@foreach($divisions as $division)<option value="{{ $division->id }}">{{ $division->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Sistem tujuan *</label><select name="destination_system" class="form-select" required><option value="AdhijasaRental">AdhijasaRental</option><option value="PenjualanApp">PenjualanApp</option></select></div>
<div class="col-md-4"><label class="form-label">Divisi tujuan (lokal)</label><select name="destination_division_id" class="form-select"><option value="">Pilih divisi lokal</option>@foreach($divisions as $division)<option value="{{ $division->id }}">{{ $division->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Kode divisi PenjualanApp</label><input name="destination_division_code" class="form-control" placeholder="Isi jika tujuan PenjualanApp"></div>
<div class="col-12"><label class="form-label">Item (berdasarkan serial number)</label><div class="row g-2">@foreach($items as $item)<div class="col-md-6"><label class="border rounded p-2 d-flex gap-2 align-items-center"><input type="checkbox" name="items[]" value="{{ $item->id }}"><span><strong>{{ $item->name }}</strong><small class="d-block text-muted">{{ $item->serial_number }} · {{ $item->division?->name ?? 'Belum ada divisi' }}</small></span></label></div>@endforeach</div></div>
<div class="col-12"><label class="form-label">Accessories (jumlah)</label><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Accessories</th><th>Stok total</th><th>Jumlah transfer</th></tr></thead><tbody>@foreach($accessories as $accessory)<tr><td>{{ $accessory->name }}</td><td>{{ $accessory->stock }} {{ $accessory->unit }}</td><td><input type="hidden" name="accessories[{{ $loop->index }}][id]" value="{{ $accessory->id }}"><input type="number" name="accessories[{{ $loop->index }}][quantity]" min="0" value="0" class="form-control form-control-sm" style="max-width:130px"></td></tr>@endforeach</tbody></table></div></div>
<div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control"></textarea></div>
</div><div class="d-flex justify-content-end mt-4"><button class="btn btn-primary">Buat Permintaan</button></div></form></section>
@endsection
