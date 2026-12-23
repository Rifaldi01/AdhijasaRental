@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Ringkasan Operasional')

@section('content')
<section class="welcome-row">
    <div><div class="eyebrow"><span></span> OVERVIEW OPERASIONAL</div><h1>Selamat datang, {{ auth()->user()->name }}.</h1><p>Pantau aset, persediaan, dan aktivitas transfer dalam satu tempat.</p></div>
    <div class="welcome-actions"><span class="role-chip"><i class="bi bi-person-badge"></i> {{ auth()->user()->getRoleNames()->first() ?? 'User' }}</span></div>
</section>
<section class="metric-grid">
    <article class="metric-card"><div class="metric-top"><span>Total Customer</span><span class="metric-icon icon-blue"><i class="bi bi-people"></i></span></div><div class="metric-value">{{ number_format($stats['customers']) }}</div><div class="metric-foot"><span>Data pelanggan</span><i class="bi bi-person-check"></i></div></article>
    <article class="metric-card"><div class="metric-top"><span>Total Rental</span><span class="metric-icon icon-purple"><i class="bi bi-clipboard2-check"></i></span></div><div class="metric-value">{{ number_format($stats['rentals']) }}</div><div class="metric-foot"><span>Riwayat transaksi</span><i class="bi bi-receipt"></i></div></article>
    <article class="metric-card metric-primary"><div class="metric-top"><span>Total Accessories</span><span class="metric-icon"><i class="bi bi-boxes"></i></span></div><div class="metric-value">{{ number_format($stats['accessories']) }}</div><div class="metric-foot"><span>Jenis perlengkapan</span><i class="bi bi-arrow-up-right"></i></div></article>
    <article class="metric-card"><div class="metric-top"><span>Total Item</span><span class="metric-icon icon-blue"><i class="bi bi-upc-scan"></i></span></div><div class="metric-value">{{ number_format($stats['items']) }}</div><div class="metric-foot"><span>Aset dengan nomor seri</span><i class="bi bi-arrow-up-right"></i></div></article>
    <article class="metric-card"><div class="metric-top"><span>Item Tersedia</span><span class="metric-icon icon-green"><i class="bi bi-check2-circle"></i></span></div><div class="metric-value">{{ number_format($stats['available_items']) }}</div><div class="metric-foot"><span>Siap digunakan</span><i class="bi bi-check2"></i></div></article>
    <article class="metric-card"><div class="metric-top"><span>Total Divisi</span><span class="metric-icon icon-purple"><i class="bi bi-buildings"></i></span></div><div class="metric-value">{{ number_format($stats['divisions']) }}</div><div class="metric-foot"><span>Lokasi pengelolaan</span><i class="bi bi-geo-alt"></i></div></article>
</section>
<section class="attention-grid">
    <article class="attention-card"><div class="attention-icon warning"><i class="bi bi-exclamation-triangle"></i></div><div><span>Perlu perhatian</span><strong>{{ number_format($stats['low_stock']) }} accessories</strong><small>Stok berada di bawah batas minimum</small></div><span class="attention-arrow"><i class="bi bi-arrow-up-right"></i></span></article>
    <article class="attention-card"><div class="attention-icon info"><i class="bi bi-arrow-left-right"></i></div><div><span>Transfer menunggu</span><strong>{{ number_format($stats['pending_transfers']) }} permintaan</strong><small>Menunggu proses persetujuan</small></div><span class="attention-arrow"><i class="bi bi-arrow-up-right"></i></span></article>
    <article class="attention-card"><div class="attention-icon info"><i class="bi bi-building-check"></i></div><div><span>Pinjaman divisi menunggu</span><strong>{{ number_format($stats['pending_division_loans']) }} permintaan</strong><small>Menunggu persetujuan peminjaman aset</small></div><span class="attention-arrow"><i class="bi bi-arrow-up-right"></i></span></article>
</section>
<section class="content-panel">
    <div class="panel-heading"><div><h2>Aktivitas transfer terbaru</h2><p>Ringkasan perpindahan stok antar divisi.</p></div><span class="panel-tag"><i class="bi bi-clock-history"></i> Terbaru</span></div>
    @if($recentTransfers->isEmpty())
        <div class="empty-state"><div class="empty-illustration"><i class="bi bi-arrow-left-right"></i></div><strong>Belum ada aktivitas transfer</strong><p>Data transfer akan tampil di sini setelah proses operasional mulai berjalan.</p></div>
    @else
        <div class="table-responsive"><table class="table activity-table align-middle mb-0"><thead><tr><th>Nomor Transfer</th><th>Status</th><th>Catatan</th><th>Tanggal</th></tr></thead><tbody>
        @foreach($recentTransfers as $transfer)
            <tr><td><strong>{{ $transfer->transfer_number }}</strong></td><td><span class="status-pill status-{{ $transfer->status }}">{{ ucfirst($transfer->status) }}</span></td><td>{{ $transfer->notes ?: '—' }}</td><td>{{ \Illuminate\Support\Carbon::parse($transfer->created_at)->format('d M Y') }}</td></tr>
        @endforeach
        </tbody></table></div>
    @endif
</section>
@endsection
