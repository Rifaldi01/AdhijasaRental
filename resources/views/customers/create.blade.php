@extends('layouts.app')

@section('title', 'Tambah Customer')
@section('breadcrumb', 'Tambah Customer')

@section('content')
<div class="mb-4"><div class="eyebrow"><span></span> DATABASE PELANGGAN</div><h1 class="h2 fw-bold mb-1">Tambah Customer</h1><p class="text-secondary mb-0">Masukkan data identitas dan kontak pelanggan.</p></div>
<form method="POST" action="{{ route('customers.store') }}" enctype="multipart/form-data">@csrf @include('customers._form')</form>
@endsection
