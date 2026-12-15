@extends('layouts.app')
@section('title', 'Pesanan')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<h1 class="flex items-center justify-center gap-2">
@include('components.icon', ['name' => 'cart', 'class' => 'size-8']) Pesanan</h1></header>
<main class="nr-orders">
@php
    $activeFilter = $status ?? request('filter');
    $tabs = [
        'belum' => 'Belum',
        'proses' => 'Dalam proses',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];
@endphp
<nav class="nr-tabs">
@foreach ($tabs as $key => $label)
<a href="{{ route('pesanan.status', $key) }}" aria-current="{{ $activeFilter === $key ? 'page' : 'false' }}">{{ $label }}</a>
@endforeach
</nav>
@php
    $states = [
        'menunggu' => ['Belum diproses', '#333', 1, 'belum'],
        'diproses' => ['Dalam proses', '#eead14', 2, 'proses'],
        'selesai' => ['Selesai', '#31ac61', 4, 'selesai'],
        'batal' => ['Batal', '#df4a58', null, 'batal'],
    ];
    $daftar = collect($daftarPesanan ?? []);
    if ($activeFilter && $daftar->isNotEmpty() && !isset($status)) {
        $map = ['belum' => 'menunggu', 'proses' => 'diproses', 'selesai' => 'selesai', 'batal' => 'batal'];
        $dbStatus = $map[$activeFilter] ?? $activeFilter;
        $daftar = $daftar->where('status', $dbStatus);
    }
@endphp
@forelse ($daftar as $pesanan)
    @php
        $state = $states[$pesanan->status] ?? ['Belum diproses', '#333', 1, 'belum'];
        $seller = optional(optional($pesanan->postinganJastip)->user)->name ?? '-';
        $namaJastip = optional($pesanan->postinganJastip)->judul ?? '-';
        $items = $pesanan->itemPesanan ?? collect();
        $first = $items->first();
        $second = $items->skip(1)->first();
        $total = number_format((float) ($pesanan->total_bayar ?? 0), 0, ',', '.');
        $tgl = optional($pesanan->tgl_pesan)->format('d M Y') ?? '-';
    @endphp
    <article class="nr-panel">
        <div class="nr-row text-xs">
            <img width="32" class="rounded-full" src="{{ asset('images/avatar-budi.png') }}" alt="">
            <b>{{ $seller }}</b>
            <small class="ml-auto">{{ $tgl }}</small>
            <small class="rounded-full px-2 text-white" style="background:{{ $state[1] }}">{{ $state[0] }}</small>
        </div>
        <h2>{{ $namaJastip }}</h2>
        @if($first)
        <div class="nr-price nr-row"><span>{{ optional($first->itemJastip)->nama_item ?? '-' }}</span><span>Rp. {{ number_format((float) ($first->subtotal ?? 0), 0, ',', '.') }}</span></div>
        @endif
        @if($second)
        <div class="nr-price nr-row"><span>{{ optional($second->itemJastip)->nama_item ?? '-' }}</span><span>Rp. {{ number_format((float) ($second->subtotal ?? 0), 0, ',', '.') }}</span></div>
        @endif
        @if($items->count() > 2)
        <div class="nr-price nr-row"><span>+ {{ $items->count() - 2 }} item lainnya</span><span></span></div>
        @endif
        <div class="nr-row">
            <strong class="text-2xl text-navy">Rp. {{ $total }}</strong>
            @if ($state[2])
                <a class="text-[10px]" href="{{ route('pesanan.progres', $pesanan->id) }}?tahap={{ $state[2] }}">Lihat detail pesanan ›</a>
            @else
                <small>Dibatalkan</small>
            @endif
        </div>
    </article>
@empty
    <p class="px-4 text-sm text-gray-500">Belum ada pesanan.</p>
@endforelse
</main>
@endsection
@section('bottom')
    @include('components.bottom-nav', ['active' => 'cart'])
@endsection
