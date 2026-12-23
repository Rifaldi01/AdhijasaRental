@extends('layouts.app')
@section('title','Data Item')
@section('breadcrumb','Data Item')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> INVENTARIS ASET</div><h1>Data Item</h1><p>Setiap item diidentifikasi dengan nomor seri unik.</p></div><a href="{{ route('items.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Item</a></section>
<section class="content-panel"><div class="panel-heading"><div><h2>Daftar item</h2><p>{{ $items->total() }} aset terdaftar</p></div><form method="GET" class="d-flex gap-2"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama / serial"><button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button></form></div>
<div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Kode aset</th><th>Nama item</th><th>Serial number</th><th>Divisi</th><th>Kondisi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->asset_code }}</td><td><strong>{{ $item->name }}</strong></td><td>{{ $item->serial_number }}</td><td>{{ $item->division?->name ?? '—' }}</td><td>{{ ucfirst(str_replace('_',' ',$item->condition)) }}</td><td><span class="status-pill {{ $item->status==='available'?'status-received':'status-pending' }}">{{ ucfirst($item->status) }}</span></td><td><a href="{{ route('items.edit',$item) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a></td></tr>@empty<tr><td colspan="7" class="text-center py-5 text-muted">Belum ada item.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $items->links() }}</div></section>
@endsection
