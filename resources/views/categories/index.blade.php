@extends('layouts.app')
@section('title','Kategori Inventaris')
@section('breadcrumb','Kategori Inventaris')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PENGATURAN INVENTARIS</div><h1>Kategori Inventaris</h1><p>Kelompokkan item dan accessories untuk memudahkan pengelolaan.</p></div></section>
<section class="content-panel p-4 mb-3"><h2 class="h6 fw-bold mb-3">Tambah kategori</h2><form method="POST" action="{{ route('categories.store') }}" class="row g-2">@csrf<div class="col-md-4"><input name="name" class="form-control" placeholder="Nama kategori" required></div><div class="col-md-6"><input name="description" class="form-control" placeholder="Deskripsi (opsional)"></div><div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div></form></section>
<section class="content-panel"><div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Kategori</th><th>Accessories</th><th>Item</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($categories as $category)
<tr>
<td><form id="category-form-{{ $category->id }}" method="POST" action="{{ route('categories.update',$category) }}">@csrf @method('PUT')</form><input form="category-form-{{ $category->id }}" name="name" value="{{ $category->name }}" class="form-control form-control-sm mb-1" required><input form="category-form-{{ $category->id }}" name="description" value="{{ $category->description }}" class="form-control form-control-sm" placeholder="Deskripsi"></td>
<td>{{ $category->accessories_count }}</td><td>{{ $category->items_count }}</td>
<td><select form="category-form-{{ $category->id }}" name="is_active" class="form-select form-select-sm"><option value="1" @selected($category->is_active)>Aktif</option><option value="0" @selected(!$category->is_active)>Nonaktif</option></select></td>
<td class="text-nowrap"><button form="category-form-{{ $category->id }}" class="btn btn-sm btn-outline-primary">Simpan</button><form method="POST" action="{{ route('categories.destroy',$category) }}" class="d-inline" onsubmit="return confirm('Arsipkan kategori?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Arsip</button></form></td>
</tr>
@empty<tr><td colspan="5" class="text-center py-4">Belum ada kategori.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $categories->links() }}</div></section>
@endsection
