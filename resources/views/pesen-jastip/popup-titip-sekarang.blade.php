{{-- Figma: 1.2 Pesen Jastip — PopUp "Titip sekarang" (202:2724) --}}
@extends('layouts.app')

@section('title', 'Titip Sekarang')
@section('hide_status_bar', true)
@section('screen_class', '!bg-transparent')

@push('page-css')
@vite(['resources/css/pages/popup.css'])
@endpush

@section('content')
<div class="overlay">
<form class="sheet !pt-4" action="{{ route('pesanan.store') }}" method="POST">
@csrf
<input type="hidden" name="postingan_jastip_id" value="{{ $jastip->id }}">

@if ($errors->any() || session('error'))
<div style="color:#c0392b;font-size:13px;margin-bottom:8px">
{{ session('error') ?? $errors->first() }}
</div>
@endif

@foreach ($itemJastipTersedia as $i => $item)
<div class="order-item">
<span class="order-item__name">{{ $item->nama_item }}</span>
<span class="order-item__price">Rp.{{ number_format($item->harga, 0, ',', '.') }}</span>
<input type="hidden" name="items[{{ $i }}][item_jastip_id]" value="{{ $item->id }}">
<input type="hidden" name="items[{{ $i }}][jumlah]" value="0" class="qty">
<div class="order-stepper">
<button type="button" data-d="-1" aria-label="Kurangi">@include('components.icon', ['name' => 'minus', 'class' => 'size-[14px]'])</button>
<span class="w-[9px] text-center font-medium qty-out">0</span>
<button type="button" data-d="1" aria-label="Tambah">@include('components.icon', ['name' => 'plus', 'class' => 'size-[14px]'])</button>
</div>
</div>
@endforeach

<label class="order-note"><input type="text" name="catatan_umum" value="{{ old('catatan_umum') }}" placeholder="Ada Catatan?..." class="w-full bg-transparent placeholder:text-mute"></label>

<div class="order-address">
@include('components.icon', ['name' => 'pin', 'class' => 'size-4 text-brand'])
<span>{{ $alamat->detail_alamat ?? 'Belum ada alamat pengantaran' }}</span>
</div>

<div class="order-ongkir"><span>Harga Ongkir</span><span>Rp.{{ number_format($jastip->biaya_jasa, 0, ',', '.') }}</span></div>

<button type="submit" class="btn btn-primary btn-lg">Titip sekarang</button>
</form>
</div>

<script>
document.querySelectorAll('.order-item').forEach(function (row) {
    var input = row.querySelector('input.qty');
    var out = row.querySelector('.qty-out');
    row.querySelectorAll('button[data-d]').forEach(function (b) {
        b.addEventListener('click', function () {
            var v = Math.max(0, (parseInt(input.value) || 0) + parseInt(b.dataset.d));
            input.value = v;
            out.textContent = v;
        });
    });
});
</script>
@endsection