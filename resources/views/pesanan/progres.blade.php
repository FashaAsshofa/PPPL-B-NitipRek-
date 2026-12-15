@extends('layouts.app')
@section('title', 'Progres Pesanan')
@section('content')
@include('components.app-bar', ['title' => 'Pesanan'])
@php
    $statusTahap = [
        'menunggu' => 1,
        'diproses' => 2,
        'diantar' => 3,
        'selesai' => 4,
        'batal' => 1,
    ];
    $defaultTahap = isset($pesanan) ? ($statusTahap[$pesanan->status] ?? 1) : 1;
    $tahap = max(1, min(4, (int) (session('tahap', request('tahap', $defaultTahap)))));
    $labels = ['Jastiper menuju lokasi', 'Jastiper berada di lokasi', 'Jastiper menuju lokasimu', 'Jastiper telah sampai'];

    $items = isset($pesanan) ? $pesanan->itemPesanan : collect([
        (object)['nama' => 'Dimsum Pangang Keju', 'subtotal' => 36000, 'itemJastip' => (object)['nama_item' => 'Dimsum Pangang Keju']],
        (object)['nama' => 'Es jeruk Tawar', 'subtotal' => 36000, 'itemJastip' => (object)['nama_item' => 'Es jeruk Tawar']],
    ]);
    $ongkir = isset($pesanan) ? (float) (optional($pesanan->postinganJastip)->biaya_jasa ?? 0) : 2000;
    $total = isset($pesanan) ? (float) ($pesanan->total_bayar ?? 0) : 46000;
    $existingRating = optional($pesanan->reviewJastiper ?? null)->rating;
@endphp
<main class="nr-panel">
@if (session('status'))
    <p class="text-sm text-green-600 mb-2" role="status">{{ session('status') }}</p>
@endif
<nav class="relative" aria-label="Tahap pengantaran">
<img class="w-full" src="{{ asset('images/progres-'.$tahap.'.png') }}" alt="{{ $labels[$tahap - 1] }}">
<div class="absolute inset-0 flex">
@foreach ($labels as $label)<a class="flex-1" href="?tahap={{ $loop->iteration }}" aria-label="{{ $label }}"></a>
@endforeach
</div></nav><hr class="my-3 border-gray-200">
@if($tahap === 3)<img class="w-full rounded-xl mb-2" src="{{ asset('images/peta-pengantaran.png') }}" alt="Lokasi pengantaran">@endif

@foreach ($items as $item)
@php
    $namaItem = optional($item->itemJastip)->nama_item ?? ($item->nama ?? '-');
    $hargaItem = (float) ($item->subtotal ?? 0);
@endphp
<div class="nr-row text-xs mb-1"><b>{{ $namaItem }}</b><span class="text-gray-400">Rp. {{ number_format($hargaItem, 0, ',', '.') }}</span></div>
@endforeach
<div class="nr-row text-xs mb-1"><b>Harga Jasa</b><span class="text-gray-400">Rp. {{ number_format($ongkir, 0, ',', '.') }}</span></div>
<p class="text-right font-bold text-xl">Rp. {{ number_format($total, 0, ',', '.') }}</p>

@if($tahap === 4)
<button class="nr-action" onclick="document.querySelector('#rating').showModal()">{{ $existingRating ? 'Lihat / Ubah Penilaian' : 'Beri Penilaian' }}</button>
<dialog id="rating">
<form method="POST" action="{{ isset($pesanan) ? route('rating.store', $pesanan->id) : '#' }}" class="nr-rating">
@csrf
<b>Beri Penilaian</b>
<div class="flex justify-center my-2">
@foreach(range(1,5) as $star)<label>
<input class="sr-only" type="radio" name="rating" value="{{ $star }}" aria-label="{{ $star }} bintang" {{ (int) $existingRating === $star ? 'checked' : '' }} required><span>{{ (int) $existingRating >= $star ? '★' : '☆' }}</span></label>
@endforeach
</div>
<button type="submit" class="btn btn-primary">Nilai</button></form></dialog>
@else
<a class="nr-action" href="{{ url('/ui/chat/percakapan') }}">Hubungi Jastiper</a>
@if($tahap === 1)<a class="nr-action text-red-500" href="{{ url('/ui/pesanan?filter=batal') }}">Cancel Pembelian</a>@endif
@endif
</main>
@if($tahap === 4)<a href="{{ auth()->check() && Route::has('timeline.index') ? route('timeline.index') : route('timeline') }}" class="nr-sticky btn btn-primary" style="width:calc(100% - 32px)">Kembali ke timeline</a>@endif
<script>
document.querySelector('.nr-rating')?.addEventListener('change', function (event) {
    this.querySelectorAll('label span').forEach((star, index) => {
        star.textContent = index < Number(event.target.value) ? '★' : '☆';
    });
});
</script>
@endsection
