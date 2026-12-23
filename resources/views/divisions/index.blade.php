@extends('layouts.app')
@section('title','Data Divisi')
@section('breadcrumb','Data Divisi')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> ORGANISASI</div><h1>Data Divisi</h1><p>Kelola lokasi atau unit pemegang item dan persediaan.</p></div></section>
<section class="content-panel p-4 mb-3"><h2 class="h6 fw-bold mb-3">Tambah divisi</h2><form method="POST" action="{{ route('divisions.store') }}" class="row g-2">@csrf<div class="col-md-2"><input name="code" class="form-control" placeholder="Kode" required></div><div class="col-md-3"><input name="name" class="form-control" placeholder="Nama divisi" required></div><div class="col-md-3"><input name="phone" class="form-control" placeholder="Telepon"></div><div class="col-md-3"><input name="address" class="form-control" placeholder="Alamat"></div><div class="col-md-1"><button class="btn btn-primary w-100">Tambah</button></div></form></section>
<section class="content-panel"><div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Kode</th><th>Nama Divisi</th><th>Telepon</th><th>Alamat</th><th>Item</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($divisions as $division)
<tr>
<td><form id="division-form-{{ $division->id }}" method="POST" action="{{ route('divisions.update',$division) }}">@csrf @method('PUT')</form><input form="division-form-{{ $division->id }}" name="code" value="{{ $division->code }}" class="form-control form-control-sm" required></td>
<td><input form="division-form-{{ $division->id }}" name="name" value="{{ $division->name }}" class="form-control form-control-sm" required></td>
<td><input form="division-form-{{ $division->id }}" name="phone" value="{{ $division->phone }}" class="form-control form-control-sm"></td>
<td><input form="division-form-{{ $division->id }}" name="address" value="{{ $division->address }}" class="form-control form-control-sm"></td>
<td>{{ $division->items_count }}</td>
<td><select form="division-form-{{ $division->id }}" name="is_active" class="form-select form-select-sm"><option value="1" @selected($division->is_active)>Aktif</option><option value="0" @selected(!$division->is_active)>Nonaktif</option></select></td>
<td class="text-nowrap"><button form="division-form-{{ $division->id }}" class="btn btn-sm btn-outline-primary">Simpan</button><form method="POST" action="{{ route('divisions.destroy',$division) }}" class="d-inline" onsubmit="return confirm('Arsipkan divisi?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Arsip</button></form></td>
</tr>
@empty<tr><td colspan="7" class="text-center py-4">Belum ada divisi.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $divisions->links() }}</div></section>
@endsection
