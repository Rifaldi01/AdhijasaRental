@extends('layouts.app')

@section('title', 'Detail Customer')
@section('breadcrumb', 'Data Customer')

@section('content')
<section class="welcome-row">
    <div><div class="eyebrow"><span></span> PROFIL CUSTOMER</div><h1>{{ $customer->name }}</h1><p>Informasi identitas dan ringkasan aktivitas rental.</p></div>
    <div class="d-flex gap-2"><a href="{{ route('customers.index') }}" class="btn btn-light">Kembali</a><a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a></div>
</section>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="metric-card"><div class="metric-top">Nomor identitas</div><div class="fs-5 fw-bold mt-3">{{ $customer->no_identity }}</div></div></div>
    <div class="col-md-4"><div class="metric-card"><div class="metric-top">Telepon / WhatsApp</div><div class="fs-5 fw-bold mt-3">{{ $customer->phone }} / {{ $customer->phn ?: '—' }}</div></div></div>
    <div class="col-md-4"><div class="metric-card"><div class="metric-top">Total transaksi rental</div><div class="metric-value">{{ number_format($customer->rentals_count) }}</div></div></div>
</div>
<section class="content-panel p-4">
    <h2 class="h6 fw-bold mb-2">Alamat</h2><p class="text-muted">{{ $customer->addres }}</p>
    <div class="row g-3 mt-1">
        @foreach($customer->image ?? [] as $path)
            <div class="col-6 col-md-3">
                <a href="{{ Storage::disk('public')->url($path) }}" target="_blank" rel="noopener"><img src="{{ Storage::disk('public')->url($path) }}" class="img-fluid rounded border" alt="Foto identitas"></a>
                <form method="POST" action="{{ route('customers.images.destroy', $customer) }}" onsubmit="return confirm('Hapus foto ini?')" class="mt-2">
                    @csrf @method('DELETE')
                    <input type="hidden" name="image" value="{{ $path }}">
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">Hapus foto</button>
                </form>
            </div>
        @endforeach
    </div>
    <hr class="my-4">
    <h2 class="h6 fw-bold">Riwayat rental</h2>
    @if($rentals instanceof \Illuminate\Pagination\AbstractPaginator && $rentals->count())
        <div class="table-responsive"><table class="table activity-table"><thead><tr><th>ID Rental</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>
        @foreach($rentals as $rental)
            <tr><td>#{{ $rental->id }}</td><td>{{ $rental->created_at?->format('d M Y') ?? '—' }}</td><td>{{ ucfirst($rental->status ?? '—') }}</td></tr>
        @endforeach
        </tbody></table></div>
        {{ $rentals->links() }}
    @else
        <p class="text-muted small mb-0">Belum ada riwayat rental yang terhubung.</p>
    @endif
</section>
@endsection
