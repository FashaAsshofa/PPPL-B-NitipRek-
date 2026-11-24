@extends('layouts.app')
@section('title', 'Progres Pesanan')
@section('content')
@include('components.app-bar', ['title' => 'Pesanan'])
@php
    $tahap = max(1, min(4, (int) request('tahap', 1)));
    $labels = ['Jastiper menuju lokasi', 'Jastiper berada di lokasi', 'Jastiper menuju lokasimu', 'Jastiper telah sampai'];
@endphp
<main class="nr-panel">
<nav class="relative" aria-label="Tahap pengantaran">
<img class="w-full" src="{{ asset('images/progres-'.$tahap.'.png') }}" alt="{{ $labels[$tahap - 1] }}">
<div class="absolute inset-0 flex">
@foreach ($labels as $label)<a class="flex-1" href="?tahap={{ $loop->iteration }}" aria-label="{{ $label }}"></a>
@endforeach
</div></nav><hr class="my-3 border-gray-200">
@if($tahap === 3)<img class="w-full rounded-xl mb-2" src="{{ asset('images/peta-pengantaran.png') }}" alt="Lokasi pengantaran">@endif
@foreach (['Dimsum Pangang Keju'=>'36.000','Es jeruk Tawar'=>'36.000','Harga Jasa'=>'2.000'] as $item=>$harga)
<div class="nr-row text-xs mb-1"><b>{{ $item }}</b><span class="text-gray-400">Rp. {{ $harga }}</span></div>
@endforeach
<p class="text-right font-bold text-xl">Rp. 46.000</p>
@if($tahap === 4)
<button class="nr-action" onclick="document.querySelector('#rating').showModal()">Beri Penilaian</button>
<dialog id="rating">
<form method="dialog" class="nr-rating"><b>Beri Penilaian</b>
<div class="flex justify-center my-2">
@foreach(range(1,5) as $star)<label>
<input class="sr-only" type="radio" name="rating" value="{{ $star }}" aria-label="{{ $star }} bintang" required><span>☆</span></label>
@endforeach
</div>
<button class="btn btn-primary">Nilai</button></form></dialog>
@else
<a class="nr-action" href="{{ url('/ui/chat/percakapan') }}">Hubungi Jastiper</a>
@if($tahap === 1)<a class="nr-action text-red-500" href="{{ url('/ui/pesanan?filter=batal') }}">Cancel Pembelian</a>@endif
@endif</main>
@if($tahap === 4)<a href="{{ route('timeline') }}" class="nr-sticky btn btn-primary" style="width:calc(100% - 32px)">Kembali ke timeline</a>@endif
<script>
document.querySelector('.nr-rating')?.addEventListener('change', function (event) {
    this.querySelectorAll('label span').forEach((star, index) => {
        star.textContent = index < Number(event.target.value) ? '★' : '☆';
    });
});
</script>
@endsection
