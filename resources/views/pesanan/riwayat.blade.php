@extends('layouts.app')
@section('title', 'Pesanan')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<h1 class="flex items-center justify-center gap-2">
@include('components.icon', ['name' => 'cart', 'class' => 'size-8']) Pesanan</h1></header>
<main class="nr-orders">
<nav class="nr-tabs">
<a href="?filter=belum" aria-current="{{ request('filter') === 'belum' ? 'page' : 'false' }}">Belum</a>
<a href="?filter=proses" aria-current="{{ request('filter') === 'proses' ? 'page' : 'false' }}">Dalam proses</a>
<a href="?filter=selesai" aria-current="{{ request('filter') === 'selesai' ? 'page' : 'false' }}">Selesai</a>
<a href="?filter=batal" aria-current="{{ request('filter') === 'batal' ? 'page' : 'false' }}">Batal</a></nav>
@php
    $orders = [
        ['belum', 'Budi Mulyadi', 'Nasi Goreng 67', 'Nasi Goreng Spesial', '15.000', 'Es Teh Nawar', '5.000', '20.000'],
        ['proses', 'Budi Mulyadi', 'Ayam Bakar Bu Karti', 'Ayam Goreng', '15.000', 'Telur Goreng', '10.000', '25.000'],
        ['selesai', 'Budi Mulyadi', 'Geprek Sejahtera', 'Ayam Geprek Bumbu Hytam', '15.000', 'Es Teh Maniez', '5.000', '20.000'],
        ['batal', 'Budi Mulyadi', 'Mie Ayam Revolusi', 'Mie Ayam Malaka', '15.000', 'Es Teh Oligarki', '5.000', '20.000'],
        ['batal', 'Siti Rahmawati', 'Nasi Goreng Spesial', 'Nasi Goreng Kampung', '20.000', 'Jus Jeruk Seger', '8.000', '28.000'],
        ['batal', 'Andi Prasetyo', 'Soto Betawi', 'Soto Betawi Asli', '25.000', 'Kerupuk Udang', '3.000', '28.000'],
        ['batal', 'Dewi Lestari', 'Pasta Carbonara', 'Pasta Italia', '35.000', 'Jus Jeruk', '12.000', '47.000'],
    ];
    $states = [
        'belum' => ['Belum diproses', '#333', 1],
        'proses' => ['Dalam proses', '#eead14', 2],
        'selesai' => ['Selesai', '#31ac61', 4],
        'batal' => ['Batal', '#df4a58', null],
    ];
@endphp
@foreach ($orders as [$key, $seller, $name, $first, $price, $second, $secondPrice, $total])
    @continue(request('filter') ? request('filter') !== $key : $loop->index >= 4)
    <article class="nr-panel">
        <div class="nr-row text-xs">
            <img width="32" class="rounded-full" src="{{ asset('images/avatar-budi.png') }}" alt="">
            <b>{{ $seller }}</b>
<small class="ml-auto">31 Juni 2026</small>
            <small class="rounded-full px-2 text-white" style="background:{{ $states[$key][1] }}">{{ $states[$key][0] }}</small>
        </div>
        <h2>{{ $name }}</h2>
        <div class="nr-price nr-row"><span>{{ $first }}</span><span>Rp. {{ $price }}</span></div>
        <div class="nr-price nr-row"><span>{{ $second }}</span><span>Rp. {{ $secondPrice }}</span></div>
        <div class="nr-row">
            <strong class="text-2xl text-navy">Rp. {{ $total }}</strong>
            @if ($states[$key][2])
                <a class="text-[10px]" href="{{ url('/ui/progres').'?tahap='.$states[$key][2] }}">Lihat detail pesanan ›</a>
            @else
                <small>Dibatalkan</small>
            @endif
        </div>
    </article>
@endforeach
</main>
@endsection
@section('bottom')
    @include('components.bottom-nav', ['active' => 'cart'])
@endsection
