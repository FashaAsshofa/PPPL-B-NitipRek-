{{-- 1: Buka halaman riwayat_pesanan --}}
@extends('layouts.app')
@section('title', 'Pesanan')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<h1 class="flex items-center justify-center gap-2">
@include('components.icon', ['name' => 'cart', 'class' => 'size-8']) Pesanan</h1></header>
<main class="nr-orders">
<nav class="nr-tabs">
@foreach (['belum' => 'Belum', 'proses' => 'Dalam proses', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $kunci => $label)
    <a href="{{ route('pesanan.status', $kunci) }}" aria-current="{{ ($status ?? null) === $kunci ? 'page' : 'false' }}">{{ $label }}</a>
@endforeach
</nav>
@forelse ($list_pesanan as $pesanan)
    @php
        $menungguVerifikasi = $pesanan->pembayaran->contains('status_verifikasi', 'menunggu');
        [$labelStatus, $warna] = match ($pesanan->status) {
            // Label mengikuti Figma hi-fi (3. Pesanan): Belum diproses, Diproses, Selesai, Dibatalkan.
            'diproses' => ['Diproses', '#eead14'],
            // Tambahan UC-10 (Anggi): status diantar ditampilkan di tab "Dalam proses".
            'diantar' => ['Diproses', '#eead14'],
            'selesai' => ['Selesai', '#31ac61'],
            'batal' => ['Dibatalkan', '#df4a58'],
            default => ['Belum diproses', '#333'],
        };
    @endphp
    <article class="nr-panel">
        <div class="nr-row text-xs">
            @include('components.icon', ['name' => 'user', 'class' => 'size-7'])
            <b>{{ $pesanan->postinganJastip->user->name }}</b>
            <small class="ml-auto">{{ $pesanan->tgl_pesan->locale('id')->translatedFormat('d M Y') }}</small>
            <small class="rounded-full px-2 text-white" style="background:{{ $warna }}">{{ $labelStatus }}</small>
        </div>
        <h2>{{ $pesanan->postinganJastip->judul }}</h2>
        @foreach ($pesanan->itemPesanan as $baris)
            <div class="nr-price nr-row"><span>{{ $baris->itemJastip->nama_item }} x{{ $baris->jumlah }}</span><span>@include('components.rupiah', ['nilai' => $baris->subtotal])</span></div>
        @endforeach
        <div class="nr-row">
            <strong class="text-2xl text-navy">@include('components.rupiah', ['nilai' => $pesanan->total_bayar])</strong>
            @if ($pesanan->status === 'menunggu' && ! $menungguVerifikasi)
                <a class="text-[11px] font-bold text-brand" href="{{ route('pembayaran.show', $pesanan->id) }}">Bayar sekarang ›</a>
            @else
                {{-- 2: Klik tombol "Lihat Detail" --}}
                <a class="text-[10px]" href="{{ route('pesanan.progres', $pesanan->id) }}">Lihat detail pesanan ›</a>
            @endif
        </div>
    </article>
@empty
    <p class="p-6 text-center text-[13px] text-mute">Belum ada pesanan.</p>
@endforelse
</main>
@endsection
@section('bottom')
    @include('components.bottom-nav', ['active' => 'cart'])
@endsection
