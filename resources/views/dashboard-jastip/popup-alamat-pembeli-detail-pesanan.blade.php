{{-- Figma: 6 Dashboard — PopUp Alamat Pembeli / Detail Pesanan (650:7018) --}}
@extends('layouts.app')

@section('title', 'Detail Pesanan — Alamat Pembeli')
@section('statis', true)

@push('page-css')
    @vite(['resources/css/pages/dashboard.css', 'resources/css/pages/popup.css', 'resources/css/pages/peta.css'])
@endpush

@section('content')
    {{-- Halaman daftar pembeli tetap tampil di belakang popup. --}}
    @include('dashboard-jastip.partials.daftar-pembeli')

    <div class="overlay overlay--atas">
        <a href="{{ route('dashboard.pembeli', $pesanan->postingan_jastip_id) }}" class="min-h-6 flex-1" aria-label="Tutup"></a>
        <div class="sheet sheet-detail !px-[21px] !pb-5">
            <h2 class="sheet__title">Detail Pesanan</h2>
            @include('components.map-view', ['class' => 'proof-map'])
            <p class="mt-2 text-[12px] font-semibold">{{ $pesanan->user->name }}: {{ $alamatPengantaran->detail_alamat }}</p>

            <div class="order-lines">
                @include('dashboard-jastip.partials.order-lines')
            </div>

            <div class="sheet-actions !mt-[10px] !gap-3">
                <a href="{{ route('pembayaran.hubungi', $pesanan->user_id) }}" class="btn btn-outline">Hubungi Pembeli</a>
                <a href="{{ route('pembayaran.buka', $pesanan->id) }}" class="btn btn-soft-brand">Bukti Pembayaran</a>
            </div>
        </div>
    </div>
@endsection
