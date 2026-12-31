{{-- UC-10 (Anggi - Melihat Status Pesanan): tampilan progres pengantaran dengan tahap dinamis, peta live Leaflet, dan popup penilaian. --}}
{{-- 2.1.1.1.1.1: Load view progress_jastip --}}
{{-- 2.1.1.1.1.1.1: Tampilkan progress jastip (driver sampai) --}}
@extends('layouts.app')
@section('title', 'Progres Pesanan')
@push('page-css')
    @vite(['resources/css/pages/peta.css'])
@endpush
@section('content')
@include('components.app-bar', ['title' => 'Pesanan', 'back' => route('pesanan.index')])
@include('components.pesan')
@php
    $status = $pesanan->status ?? null;
    $tahap = isset($pesanan) ? $pesanan->tahap_progres : 1;
    $labels = ['Jastiper menuju lokasi', 'Jastiper berada di lokasi', 'Jastiper menuju lokasimu', 'Jastiper telah sampai'];
    $menungguVerifikasi = isset($pesanan) && $pesanan->pembayaran()->where('status_verifikasi', 'menunggu')->exists();
    $items = isset($pesanan) ? $pesanan->itemPesanan : collect([
        (object)['nama' => 'Dimsum Pangang Keju', 'subtotal' => 36000, 'itemJastip' => (object)['nama_item' => 'Dimsum Pangang Keju']],
        (object)['nama' => 'Es jeruk Tawar', 'subtotal' => 36000, 'itemJastip' => (object)['nama_item' => 'Es jeruk Tawar']],
    ]);
    $ongkir = isset($pesanan) ? (float) ($pesanan->total_bayar - $pesanan->itemPesanan->sum('subtotal')) : 2000;
    $total = isset($pesanan) ? (float) $pesanan->total_bayar : 46000;
@endphp
<main class="nr-panel">
@if ($status === 'batal')
    <p class="text-center font-bold text-danger">Pesanan dibatalkan</p>
@elseif (isset($pesanan) && ! in_array($status, ['diproses', 'diantar', 'selesai'], true))
    {{-- Status belum masuk proses: tidak menampilkan kalimat. --}}
@else
    <nav class="relative" aria-label="Tahap pengantaran">
        <img class="w-full" src="{{ asset('images/progres-'.$tahap.'.png') }}" alt="{{ $labels[$tahap - 1] }}">
    </nav>
@endif
<hr class="my-3 border-gray-200">
@if ($tahap === 3 && $status !== 'batal')
    @php
        $alamatTujuan = $pesanan->alamatPengantaran ?? null;
        $punyaTujuan = $alamatTujuan !== null && $alamatTujuan->punyaKoordinat();
    @endphp
    @if ($punyaTujuan)
        {{-- Peta live: pin tujuan pembeli dan posisi terakhir jastiper (diperbarui tiap 3 detik). --}}
        <div class="peta-pengantaran"
            data-peta-pengantaran
            data-tujuan-lat="{{ $alamatTujuan->latitude }}"
            data-tujuan-lng="{{ $alamatTujuan->longitude }}"
            data-jastiper-lat="{{ $lokasiJastiper['lat'] ?? '' }}"
            data-jastiper-lng="{{ $lokasiJastiper['lng'] ?? '' }}"
            data-lokasi-url="{{ route('pesanan.lokasi.baca', $pesanan->id) }}"
            data-maskot-url="{{ asset('images/maskot-acc.png') }}"></div>
    @else
        <img class="w-full rounded-xl mb-2" src="{{ asset('images/peta-pengantaran.png') }}" alt="Lokasi pengantaran">
    @endif
@endif
<p class="mb-1 text-sm font-bold">{{ optional($pesanan->postinganJastip ?? null)->judul }}</p>
<p class="mb-3 text-xs text-gray-400">Diantar ke {{ optional($pesanan->alamatPengantaran ?? null)->detail_alamat }}</p>
@foreach ($items as $baris)
    <div class="nr-row text-xs mb-1"><b>{{ $baris->itemJastip->nama_item ?? $baris->nama }} x{{ $baris->jumlah ?? 1 }}</b><span class="text-gray-400">@include('components.rupiah', ['nilai' => $baris->subtotal])</span></div>
@endforeach
<div class="nr-row text-xs mb-1"><b>Harga Jasa</b><span class="text-gray-400">@include('components.rupiah', ['nilai' => $ongkir])</span></div>
<p class="text-right font-bold text-xl">@include('components.rupiah', ['nilai' => $total])</p>

@if ($status === 'selesai')
    @if ($pesanan->reviewJastiper)
        <p class="nr-action">Penilaianmu: {{ str_repeat('★', $pesanan->reviewJastiper->rating) }}</p>
    @else
        {{-- 3: Klik tombol "Beri Penilaian" --}}
        <button class="nr-action" onclick="document.querySelector('#rating').showModal()">Beri Penilaian</button>
        {{-- 3.1.1.1: Load view popup_rating_jastip --}}
        {{-- 3.1.1.1.1: tampilkan popup rating --}}
        <dialog id="rating">
        {{-- 4.1: Panggil Method Simpan Rating ke Server --}}
        <form method="post" action="{{ route('rating.store', $pesanan->id) }}" class="nr-rating">@csrf<b>Beri Penilaian</b>
        <div class="flex justify-center my-2">
        {{-- 4: Pilih rating (bintang) --}}
        @foreach (range(1, 5) as $star)<label>
        <input class="sr-only" type="radio" name="rating" value="{{ $star }}" aria-label="{{ $star }} bintang" required><span>☆</span></label>
        @endforeach
        </div>
        <button class="btn btn-primary">Nilai</button></form></dialog>
    @endif
@elseif (isset($pesanan) && $status !== 'batal')
    <a class="nr-action" href="{{ url('/ui/chat/percakapan') }}">Hubungi Jastiper</a>
    @if ($status === 'menunggu')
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
