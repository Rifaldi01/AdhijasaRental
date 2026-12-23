@extends('layouts.app')
@section('title','Notifikasi')
@section('breadcrumb','Notifikasi')
@section('content')
<section class="welcome-row"><div><div class="eyebrow"><span></span> PEMBERITAHUAN</div><h1>Notifikasi</h1><p>Informasi aktivitas rental, stok, dan transfer sistem.</p></div></section>
<section class="content-panel"><div class="divide-y">
@forelse($notifications as $notification)
    <a href="{{ route('notifications.read',$notification->id) }}" class="d-flex align-items-start gap-3 p-3 border-bottom text-decoration-none">
        <span class="attention-icon {{ data_get($notification->data,'level')==='warning'?'warning':'info' }}"><i class="bi bi-bell"></i></span>
        <span class="flex-grow-1"><strong class="d-block text-dark">{{ data_get($notification->data,'title','Pemberitahuan') }}</strong><span class="d-block text-muted small">{{ data_get($notification->data,'message') }}</span><small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small></span>
        @if(!$notification->read_at)<span class="badge text-bg-primary">Baru</span>@endif
    </a>
@empty<div class="p-5 text-center text-muted">Belum ada notifikasi.</div>@endforelse
</div><div class="p-3">{{ $notifications->links() }}</div></section>
@endsection
