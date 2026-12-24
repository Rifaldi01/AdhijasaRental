@extends('layouts.app')

@php($editing = $rental->exists)
@section('title', $editing ? 'Edit Rental' : 'Buat Rental')
@section('breadcrumb', 'Data Rental')

@section('content')
<section class="welcome-row">
    <div><div class="eyebrow"><span></span> OPERASIONAL</div><h1>{{ $editing ? 'Edit Permintaan Rental' : 'Buat Permintaan Rental' }}</h1><p>Rental baru akan berstatus menunggu hingga disetujui.</p></div>
    <a href="{{ route('rentals.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</section>
<section class="content-panel p-4">
<form method="POST" action="{{ $editing ? route('rentals.update', $rental) : route('rentals.store') }}">
    @csrf @if($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Divisi peminjaman *</label><select name="division_id" class="form-select" required><option value="">Pilih divisi</option>@foreach($divisions as $division)<option value="{{ $division->id }}" @selected(old('division_id', $rental->division_id)==$division->id)>{{ $division->name }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Customer *</label><select name="customer_id" class="form-select" required><option value="">Pilih customer</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected(old('customer_id', $rental->customer_id)==$customer->id)>{{ $customer->name }} — {{ $customer->phone }}</option>@endforeach</select>@error('customer_id')<small class="text-danger">{{ $message }}</small>@enderror</div>
        <div class="col-md-6"><label class="form-label">Nomor invoice</label><input name="no_inv" class="form-control" value="{{ old('no_inv', $rental->no_inv) }}" placeholder="Otomatis jika kosong"></div>
        <div class="col-12"><label class="form-label">Item / serial number *</label><select name="item_id[]" class="form-select" multiple size="6" required>@foreach($items as $item)<option value="{{ $item->id }}" @selected(in_array($item->id, old('item_id', $rental->item_id ?? []))) data-division="{{ $item->division_id }}">{{ $item->name }} — {{ $item->serial_number }} ({{ $item->division?->name ?? 'Tanpa divisi' }})</option>@endforeach</select><small class="text-muted">Gunakan Ctrl / Command untuk memilih lebih dari satu item.</small>@error('item_id')<small class="d-block text-danger">{{ $message }}</small>@enderror</div>
        <div class="col-12"><label class="form-label">Accessories</label>
            <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Accessories</th><th>Stok tersedia</th><th style="width:180px">Jumlah</th></tr></thead><tbody>
            @foreach($accessories as $accessory)
                @php($existingQty = $rental->exists ? (int) optional($rental->accessories->firstWhere('id', $accessory->id))->pivot?->quantity : 0)
                <tr><td>{{ $accessory->name }}</td><td>{{ $accessory->stock }} {{ $accessory->unit }}</td><td><input type="hidden" name="accessories[{{ $loop->index }}][id]" value="{{ $accessory->id }}"><input type="number" min="0" max="{{ $accessory->stock }}" name="accessories[{{ $loop->index }}][quantity]" class="form-control form-control-sm" value="{{ old('accessories.'.$loop->index.'.quantity', $existingQty) }}"></td></tr>
            @endforeach
            </tbody></table></div>
        </div>
        <div class="col-md-6"><label class="form-label">Tanggal mulai *</label><input type="date" name="date_start" class="form-control" value="{{ old('date_start', $rental->date_start?->format('Y-m-d')) }}" required></div>
        <div class="col-md-6"><label class="form-label">Tanggal selesai *</label><input type="date" name="date_end" class="form-control" value="{{ old('date_end', $rental->date_end?->format('Y-m-d')) }}" required></div>
        <div class="col-md-4"><label class="form-label">Total invoice</label><input type="number" min="0" name="total_invoice" class="form-control" value="{{ old('total_invoice', $rental->total_invoice) }}"></div>
        <div class="col-md-4"><label class="form-label">Pembayaran masuk</label><input type="number" min="0" name="nominal_in" class="form-control" value="{{ old('nominal_in', $rental->nominal_in ?? 0) }}"></div>
        <div class="col-md-4"><label class="form-label">Diskon</label><input type="number" min="0" name="diskon" class="form-control" value="{{ old('diskon', $rental->diskon ?? 0) }}"></div>
        <div class="col-md-4"><label class="form-label">Fee</label><input type="number" min="0" name="fee" class="form-control" value="{{ old('fee', $rental->fee ?? 0) }}"></div>
        <div class="col-md-4"><label class="form-label">Ongkir</label><input type="number" min="0" name="ongkir" class="form-control" value="{{ old('ongkir', $rental->ongkir ?? 0) }}"></div>
        <div class="col-md-4"><label class="form-label">Tanggal invoice</label><input type="date" name="tgl_inv" class="form-control" value="{{ old('tgl_inv', $rental->tgl_inv?->format('Y-m-d')) }}"></div>
        <div class="col-md-6"><label class="form-label">Nama perusahaan</label><input name="name_company" class="form-control" value="{{ old('name_company', $rental->name_company) }}"></div>
        <div class="col-md-6"><label class="form-label">Nomor PO</label><input name="no_po" class="form-control" value="{{ old('no_po', $rental->no_po) }}"></div>
        <div class="col-md-6"><label class="form-label">Telepon perusahaan</label><input name="phone_company" class="form-control" value="{{ old('phone_company', $rental->phone_company) }}"></div>
        <div class="col-md-6"><label class="form-label">Alamat perusahaan</label><input name="addres_company" class="form-control" value="{{ old('addres_company', $rental->addres_company) }}"></div>
        <div class="col-md-6"><label class="form-label">Keterangan item</label><textarea name="keterangan_item" class="form-control">{{ old('keterangan_item', $rental->keterangan_item) }}</textarea></div>
        <div class="col-md-6"><label class="form-label">Keterangan accessories</label><textarea name="keterangan_acces" class="form-control">{{ old('keterangan_acces', $rental->keterangan_acces) }}</textarea></div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top"><a href="{{ route('rentals.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary" type="submit">Simpan Rental</button></div>
</form>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const divisionSelect = document.querySelector('select[name="division_id"]');
    const itemSelect = document.querySelector('select[name="item_id[]"]');
    if (!divisionSelect || !itemSelect) return;

    const filterItemsByDivision = () => {
        const divisionId = divisionSelect.value;
        Array.from(itemSelect.options).forEach(option => {
            if (!option.value) return;
            const matches = divisionId !== '' && option.dataset.division === divisionId;
            option.hidden = !matches;
            option.disabled = !matches;
            if (!matches) option.selected = false;
        });
    };

    divisionSelect.addEventListener('change', filterItemsByDivision);
    filterItemsByDivision();
});
</script>
@endsection
