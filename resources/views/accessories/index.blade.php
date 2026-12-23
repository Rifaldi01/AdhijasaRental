@extends('layouts.app')
@section('title','Data Accessories')
@section('breadcrumb','Data Accessories')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> INVENTARIS</div><h1>Data Accessories</h1><p>Persediaan accessories dilengkapi catatan setiap perubahan stok.</p></div><a href="{{ route('accessories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Accessories</a></section>
<section class="content-panel"><div class="panel-heading"><div><h2>Daftar accessories</h2><p>{{ $accessories->total() }} jenis accessories</p></div></div>
<div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Kode</th><th>Nama</th><th>Stok</th><th>Minimum</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($accessories as $accessory)<tr><td>{{ $accessory->code }}</td><td><strong>{{ $accessory->name }}</strong></td><td>{{ number_format($accessory->stock) }} {{ $accessory->unit }}</td><td>{{ $accessory->minimum_stock }}</td><td><span class="status-pill {{ $accessory->stock <= $accessory->minimum_stock ? 'status-pending' : 'status-received' }}">{{ $accessory->stock <= $accessory->minimum_stock ? 'Stok rendah' : 'Aman' }}</span></td><td class="text-end text-nowrap"><a href="{{ route('accessories.edit',$accessory) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('accessories.stock',$accessory) }}" class="d-inline-flex gap-1">@csrf @method('PATCH')<input type="hidden" name="direction" value="in"><input type="hidden" name="quantity" value="1"><input type="hidden" name="notes" value="Penyesuaian stok cepat"><button class="btn btn-sm btn-light" title="Tambah 1 stok"><i class="bi bi-plus-circle"></i></button></form>
</td></tr>@empty<tr><td colspan="6" class="text-center py-5 text-muted">Belum ada accessories.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $accessories->links() }}</div></section>
@endsection
