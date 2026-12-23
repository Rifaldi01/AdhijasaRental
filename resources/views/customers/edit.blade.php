@extends('layouts.app')

@section('title', 'Edit Customer')
@section('breadcrumb', 'Edit Customer')

@section('content')
<div class="mb-4"><div class="eyebrow"><span></span> DATABASE PELANGGAN</div><h1 class="h2 fw-bold mb-1">Edit Customer</h1><p class="text-secondary mb-0">Perbarui informasi {{ $customer->name }}.</p></div>
<form method="POST" action="{{ route('customers.update', $customer) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('customers._form')</form>
@endsection
