@extends('layouts.app')

@php($editing = $customer->exists)
@section('title', $editing ? 'Edit Customer' : 'Tambah Customer')
@section('breadcrumb', 'Data Customer')

@section('content')
<section class="welcome-row">
    <div><div class="eyebrow"><span></span> MASTER DATA</div><h1>{{ $editing ? 'Edit Customer' : 'Tambah Customer' }}</h1><p>Lengkapi informasi customer dan unggah foto identitas jika tersedia.</p></div>
    <a href="{{ route('customers.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</section>
<section class="content-panel p-4">
    <form method="POST" action="{{ $editing ? route('customers.update', $customer) : route('customers.store') }}" enctype="multipart/form-data">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama lengkap <span class="text-danger">*</span></label>
                <input name="name" class="form-control" value="{{ old('name', $customer->name) }}" required maxlength="160">
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nomor identitas / NIK <span class="text-danger">*</span></label>
                <input name="no_identity" class="form-control" value="{{ old('no_identity', $customer->no_identity) }}" required>
                @error('no_identity')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nomor telepon <span class="text-danger">*</span></label>
                <input name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" required>
                @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nomor WhatsApp</label>
                <input name="phn" class="form-control" value="{{ old('phn', $customer->phn) }}">
                @error('phn')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Alamat lengkap <span class="text-danger">*</span></label>
                <textarea name="addres" rows="3" class="form-control" required>{{ old('addres', $customer->addres) }}</textarea>
                @error('addres')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Foto identitas (maks. 8 file, 5 MB/file)</label>
                <input type="file" name="image[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
                @error('image.*')<div class="text-danger small">{{ $message }}</div>@enderror
                @if($editing && count($customer->image ?? []))
                    <div class="d-flex flex-wrap gap-3 mt-3">
                        @foreach($customer->image as $path)
                            <div class="border rounded p-2" style="width:150px">
                                <a href="{{ Storage::disk('public')->url($path) }}" target="_blank" rel="noopener"><img src="{{ Storage::disk('public')->url($path) }}" alt="Foto identitas" class="img-fluid rounded" style="height:90px;width:100%;object-fit:cover"></a>
                                <form method="POST" action="{{ route('customers.images.destroy', [$customer, 'image' => $path]) }}" onsubmit="return confirm('Hapus foto ini?')" class="mt-2">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="image" value="{{ $path }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">Hapus foto</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('customers.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Simpan Customer</button>
        </div>
    </form>
</section>
@endsection
