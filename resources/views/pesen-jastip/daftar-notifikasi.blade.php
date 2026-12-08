@extends('layouts.app')
@section('title', 'Notifikasi')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<h1 class="flex items-center justify-center gap-2">
@include('components.icon', ['name' => 'bell', 'class' => 'size-8']) Notifikasi</h1></header>
<main class="pb-16">
@forelse ($daftarNotifikasi as $notifikasi)
    @php
        // Notifikasi untuk jastiper membuka dashboard, untuk pembeli membuka progres pesanan.
        $tujuan = match (true) {
            ! $notifikasi->pesanan => route('pesanan.index'),
            $notifikasi->pesanan->user_id === auth()->id() => route('pesanan.progres', $notifikasi->pesanan_id),
            default => route('dashboard.calon-pembeli', $notifikasi->pesanan->postingan_jastip_id),
        };
    @endphp
    <a href="{{ $tujuan }}" class="nr-panel nr-row">
        <img width="46" src="{{ asset('images/maskot-tunggu.png') }}" alt="">
        <div class="flex-1"><b class="text-sm">{{ $notifikasi->judul }}</b>
        <p class="text-xs my-1">{{ $notifikasi->pesan }}</p>
        <small>{{ $notifikasi->pesanan?->postinganJastip->judul }} {{ $notifikasi->created_at?->locale('id')->diffForHumans() }}</small></div>
    </a>
@empty
    <p class="p-6 text-center text-[13px] text-mute">Belum ada notifikasi.</p>
@endforelse
</main>
@endsection
@section('bottom')
@include('components.bottom-nav', ['active' => 'bell'])
@endsection
