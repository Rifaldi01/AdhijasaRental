@extends('layouts.app')
@section('title','Data Bank')
@section('breadcrumb','Data Bank')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> MASTER PEMBAYARAN</div><h1>Data Bank</h1><p>Daftar bank yang dapat dipilih pada pencatatan pembayaran.</p></div></section>
<section class="content-panel p-4 mb-3"><form method="POST" action="{{ route('banks.store') }}" class="row g-2">@csrf<div class="col-md-5"><input name="name" class="form-control" placeholder="Nama bank" required></div><div class="col-md-5"><input name="code" class="form-control" placeholder="Kode bank" required></div><div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div></form></section>
<section class="content-panel"><div class="table-responsive"><table class="table activity-table"><thead><tr><th>Nama</th><th>Kode</th><th></th></tr></thead><tbody>@forelse($banks as $bank)<tr><td>{{ $bank->name }}</td><td>{{ $bank->code }}</td><td class="text-end"><form method="POST" action="{{ route('banks.destroy',$bank) }}" onsubmit="return confirm('Hapus bank?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td></tr>@empty<tr><td colspan="3" class="text-center py-4">Belum ada bank.</td></tr>@endforelse</tbody></table></div><div class="p-3">{{ $banks->links() }}</div></section>
@endsection
