@extends('layouts.app')
@section('title', 'Progres Pesanan')
@section('content')
@include('components.app-bar', ['title' => 'Pesanan'])
@php
    $tahap = ['menunggu' => 1, 'diproses' => 2, 'selesai' => 4][$pesanan->status] ?? 1;
    $labels = ['Jastiper menuju lokasi', 'Jastiper berada di lokasi', 'Jastiper menuju lokasimu', 'Jastiper telah sampai'];
    $ulasan = $pesanan->reviewJastiper;
    if ($ulasan instanceof \Illuminate\Database\Eloquent\Collection) { $ulasan = $ulasan->first(); }
@endphp
<main class="nr-panel">
<nav class="relative" aria-label="Tahap pengantaran">
<img class="w-full" src="{{ asset('images/progres-'.$tahap.'.png') }}" alt="{{ $labels[$tahap - 1] }}">
</nav><hr class="my-3 border-gray-200">

@if (session('ok'))
<p style="color:#2e7d32;font-size:14px;margin-bottom:8px">{{ session('ok') }}</p>
@endif
@if ($errors->any())
<p style="color:#c0392b;font-size:13px;margin-bottom:8px">{{ $errors->first() }}</p>
@endif

<div class="nr-row text-xs mb-1"><b>{{ $pesanan->postinganJastip->judul }}</b><span class="text-gray-400">{{ $pesanan->postinganJastip->user->name }}</span></div>
@foreach ($pesanan->itemPesanan as $ip)
<div class="nr-row text-xs mb-1"><b>{{ $ip->jumlah }}x {{ $ip->itemJastip->nama_item }}</b><span class="text-gray-400">Rp. {{ number_format($ip->subtotal, 0, ',', '.') }}</span></div>
@endforeach
<div class="nr-row text-xs mb-1"><b>Harga Jasa</b><span class="text-gray-400">Rp. {{ number_format($pesanan->postinganJastip->biaya_jasa, 0, ',', '.') }}</span></div>
<p class="text-right font-bold text-xl">Rp. {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</p>

@if ($tahap === 4)
    @if ($ulasan)
        <p class="text-center my-2">Penilaian kamu: {{ str_repeat('★', $ulasan->rating) }}{{ str_repeat('☆', 5 - $ulasan->rating) }}</p>
    @endif
    <button class="nr-action" onclick="document.querySelector('#rating').showModal()">{{ $ulasan ? 'Ubah Penilaian' : 'Beri Penilaian' }}</button>
    <dialog id="rating">
    <form method="POST" action="{{ route('rating.store', $pesanan->id) }}" class="nr-rating">@csrf
    <b>Beri Penilaian</b>
    <div class="flex justify-center my-2">
    @foreach (range(1, 5) as $star)<label>
    <input class="sr-only" type="radio" name="rating" value="{{ $star }}" aria-label="{{ $star }} bintang" required><span>☆</span></label>
    @endforeach
    </div>
    <button class="btn btn-primary">Nilai</button></form></dialog>
@else
    <a class="nr-action" href="{{ url('/ui/chat/percakapan') }}">Hubungi Jastiper</a>
@endif
</main>
@if ($tahap === 4)<a href="{{ url('/timeline') }}" class="nr-sticky btn btn-primary" style="width:calc(100% - 32px)">Kembali ke timeline</a>@endif
<script>
document.querySelector('.nr-rating')?.addEventListener('change', function (event) {
    this.querySelectorAll('label span').forEach((star, index) => {
        star.textContent = index < Number(event.target.value) ? '★' : '☆';
    });
});
</script>
@endsection