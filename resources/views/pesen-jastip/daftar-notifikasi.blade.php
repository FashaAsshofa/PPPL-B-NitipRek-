@extends('layouts.app')
@section('title', 'Notifikasi')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<h1 class="flex items-center justify-center gap-2">
@include('components.icon', ['name' => 'bell', 'class' => 'size-8']) Notifikasi</h1></header>
<main class="pb-16">
<a href="{{ url('/ui/progres?tahap=1') }}" class="nr-panel nr-row">
<img width="46" src="{{ asset('images/maskot-tunggu.png') }}" alt="">
<div class="flex-1"><b class="text-sm">Jastiper otw beli!</b>
<p class="text-xs my-1">Jastiper saat ini lagi dalam perjalanan menuju lokasi.</p>
<small>📍 Penyetan Podjok</small></div></a>
<a href="{{ url('/ui/progres?tahap=2') }}" class="nr-panel nr-row">
<img width="46" src="{{ asset('images/maskot-tunggu.png') }}" alt="">
<div class="flex-1"><b class="text-sm">Jastiper nyampe di lokasi!</b>
<p class="text-xs my-1">Jastiper saat ini udah sampai di lokasi pembelian.</p>
<small>📍 Penyetan Podjok</small></div></a>
<a href="{{ url('/ui/progres?tahap=3') }}" class="nr-panel nr-row">
<img width="46" src="{{ asset('images/maskot-tunggu.png') }}" alt="">
<div class="flex-1"><b class="text-sm">Pesanan telah diterima!</b>
<p class="text-xs my-1">Pesanan telah berhasil diantarkan dengan selamat.</p>
<small>📍 Penyetan Podjok</small></div></a>
<a href="{{ url('/ui/progres?tahap=4') }}" class="nr-panel nr-row">
<img width="46" src="{{ asset('images/maskot-tunggu.png') }}" alt="">
<div class="flex-1"><b class="text-sm">Pesanan telah diterima!</b>
<p class="text-xs my-1">Pesanan telah berhasil diantarkan dengan selamat.</p>
<small>📍 Warkop 99</small></div></a>
<a href="{{ url('/ui/progres?tahap=4') }}" class="nr-panel nr-row">
<img width="46" src="{{ asset('images/maskot-tunggu.png') }}" alt="">
<div class="flex-1"><b class="text-sm">Pesanan telah diterima!</b>
<p class="text-xs my-1">Pesanan telah berhasil diantarkan dengan selamat.</p>
<small>📍 Warung Tegal Gali</small></div></a></main>
@endsection
@section('bottom')
@include('components.bottom-nav', ['active' => 'bell'])
@endsection
