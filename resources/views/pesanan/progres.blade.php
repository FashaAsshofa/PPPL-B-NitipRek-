@extends('layouts.app')
@section('title', 'Progres Pesanan')
@section('content')
@include('components.app-bar', ['title' => 'Pesanan', 'back' => route('pesanan.index')])
@include('components.pesan')
@php
    $statusTahap = [
        'menunggu' => 1,
        'diproses' => 2,
        'diantar' => 3,
        'selesai' => 4,
        'batal' => 1,
    ];
    $defaultTahap = $statusTahap[$pesanan->status] ?? 1;
    $tahap = max(1, min(4, (int) request('tahap', $defaultTahap)));
    $labels = ['Jastiper menuju lokasi', 'Jastiper berada di lokasi', 'Jastiper menuju lokasimu', 'Jastiper telah sampai'];
    $menungguVerifikasi = $pesanan->pembayaran()->where('status_verifikasi', 'menunggu')->exists();
    $existingRating = optional($pesanan->reviewJastiper)->rating;
@endphp
<main class="nr-panel">
@if ($pesanan->status === 'batal')
    <p class="text-center font-bold text-danger">Pesanan dibatalkan</p>
@elseif ($pesanan->status !== 'diproses' && $pesanan->status !== 'selesai')
    <p class="text-center font-bold">{{ $menungguVerifikasi ? 'Menunggu verifikasi jastiper' : 'Menunggu pembayaran' }}</p>
@else
    <nav class="relative" aria-label="Tahap pengantaran">
        <img class="w-full" src="{{ asset('images/progres-'.$tahap.'.png') }}" alt="{{ $labels[$tahap - 1] }}">
        <div class="absolute inset-0 flex">
        @foreach ($labels as $label)<a class="flex-1" href="?tahap={{ $loop->iteration }}" aria-label="{{ $label }}"></a>
        @endforeach
        </div>
    </nav>
@endif
<hr class="my-3 border-gray-200">
@if($tahap === 3 && $pesanan->status !== 'batal')<img class="w-full rounded-xl mb-2" src="{{ asset('images/peta-pengantaran.png') }}" alt="Lokasi pengantaran">@endif
<p class="mb-1 text-sm font-bold">{{ $pesanan->postinganJastip->judul }}</p>
<p class="mb-3 text-xs text-gray-400">Diantar ke {{ $pesanan->alamatPengantaran->detail_alamat }}</p>
@foreach ($pesanan->itemPesanan as $baris)
    <div class="nr-row text-xs mb-1"><b>{{ $baris->itemJastip->nama_item }} x{{ $baris->jumlah }}</b><span class="text-gray-400">@include('components.rupiah', ['nilai' => $baris->subtotal])</span></div>
@endforeach
<div class="nr-row text-xs mb-1"><b>Harga Jasa</b><span class="text-gray-400">@include('components.rupiah', ['nilai' => $pesanan->total_bayar - $pesanan->itemPesanan->sum('subtotal')])</span></div>
<p class="text-right font-bold text-xl">@include('components.rupiah', ['nilai' => $pesanan->total_bayar])</p>

@if ($pesanan->status === 'selesai')
    @if ($pesanan->reviewJastiper)
        <p class="nr-action">Penilaianmu: {{ str_repeat('★', $pesanan->reviewJastiper->rating) }}</p>
    @endif
        <button class="nr-action" onclick="document.querySelector('#rating').showModal()">{{ $pesanan->reviewJastiper ? 'Ubah Penilaian' : 'Beri Penilaian' }}</button>
        <dialog id="rating">
        <form method="post" action="{{ route('rating.store', $pesanan->id) }}" class="nr-rating">@csrf<b>Beri Penilaian</b>
        <div class="flex justify-center my-2">
        @foreach (range(1, 5) as $star)<label>
        <input class="sr-only" type="radio" name="rating" value="{{ $star }}" aria-label="{{ $star }} bintang" {{ (int) $existingRating === $star ? 'checked' : '' }} required><span>{{ (int) $existingRating >= $star ? '★' : '☆' }}</span></label>
        @endforeach
        </div>
        <button class="btn btn-primary">Nilai</button></form></dialog>
@elseif ($pesanan->status !== 'batal')
    <a class="nr-action" href="{{ url('/ui/chat/percakapan') }}">Hubungi Jastiper</a>
    @if ($pesanan->status === 'menunggu')
        @unless ($menungguVerifikasi)<a class="nr-action text-brand" href="{{ route('pembayaran.show', $pesanan->id) }}">Bayar Sekarang</a>@endunless
        <form method="post" action="{{ route('pesanan.batal', $pesanan->id) }}">@csrf<button class="nr-action text-red-500">Cancel Pembelian</button></form>
    @endif
@endif
</main>
<a href="{{ route('timeline.index') }}" class="nr-sticky btn btn-primary" style="width:calc(100% - 32px)">Kembali ke timeline</a>
<script>
document.querySelector('.nr-rating')?.addEventListener('change', function (event) {
    this.querySelectorAll('label span').forEach((star, index) => {
        star.textContent = index < Number(event.target.value) ? '★' : '☆';
    });
});
</script>
@endsection
