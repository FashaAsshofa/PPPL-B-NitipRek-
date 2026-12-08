@extends('layouts.app')
@section('title', 'Pesanan')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<h1 class="flex items-center justify-center gap-2">
@include('components.icon', ['name' => 'cart', 'class' => 'size-8']) Pesanan</h1></header>
<main class="nr-orders">
@php
    $aktif = $status ?? null;
    $states = [
        'menunggu' => ['Belum diproses', '#333', true],
        'diproses' => ['Dalam proses', '#eead14', true],
        'selesai' => ['Selesai', '#31ac61', true],
        'batal' => ['Batal', '#df4a58', false],
    ];
@endphp
<nav class="nr-tabs">
<a href="{{ route('pesanan.status', 'belum') }}" aria-current="{{ $aktif === 'belum' ? 'page' : 'false' }}">Belum</a>
<a href="{{ route('pesanan.status', 'proses') }}" aria-current="{{ $aktif === 'proses' ? 'page' : 'false' }}">Dalam proses</a>
<a href="{{ route('pesanan.status', 'selesai') }}" aria-current="{{ $aktif === 'selesai' ? 'page' : 'false' }}">Selesai</a>
<a href="{{ route('pesanan.status', 'batal') }}" aria-current="{{ $aktif === 'batal' ? 'page' : 'false' }}">Batal</a></nav>

@forelse (($daftarPesanan ?? []) as $p)
@php $st = $states[$p->status] ?? [ucfirst($p->status), '#333', true]; @endphp
<article class="nr-panel">
<div class="nr-row text-xs">
<img width="32" class="rounded-full" src="{{ asset('images/avatar-budi.png') }}" alt="">
<b>{{ $p->postinganJastip->user->name }}</b>
<small class="ml-auto">{{ \Carbon\Carbon::parse($p->tgl_pesan)->locale('id')->translatedFormat('d F Y') }}</small>
<small class="rounded-full px-2 text-white" style="background:{{ $st[1] }}">{{ $st[0] }}</small>
</div>
<h2>{{ $p->postinganJastip->judul }}</h2>
@foreach ($p->itemPesanan as $ip)
<div class="nr-price nr-row"><span>{{ $ip->jumlah }}x {{ $ip->itemJastip->nama_item }}</span><span>Rp. {{ number_format($ip->subtotal, 0, ',', '.') }}</span></div>
@endforeach
<div class="nr-row">
<strong class="text-2xl text-navy">Rp. {{ number_format($p->total_bayar, 0, ',', '.') }}</strong>
@if ($st[2])
<a class="text-[10px]" href="{{ route('pesanan.progres', $p->id) }}">Lihat detail pesanan ›</a>
@else
<small>Dibatalkan</small>
@endif
</div>
</article>
@empty
<p style="text-align:center;padding:2rem">Belum ada pesanan.</p>
@endforelse
</main>
@endsection
@section('bottom')
@include('components.bottom-nav', ['active' => 'cart'])
@endsection