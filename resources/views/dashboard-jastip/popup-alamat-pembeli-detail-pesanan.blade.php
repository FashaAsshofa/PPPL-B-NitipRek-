{{-- Figma: 6 Dashboard — PopUp Alamat Pembeli / Detail Pesanan (650:7018) --}}
@extends('layouts.app')

@section('title', 'Detail Pesanan — Alamat Pembeli')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/popup.css', 'resources/css/pages/peta.css'])
@endpush

@section('content')
    <div class="overlay">
        <div class="sheet sheet-detail !px-[21px] !pb-5">
            <h2 class="sheet__title">Detail Pesanan</h2>
            <a href="{{ route('dashboard-jastip.peta-pembeli') }}" class="block">@include('components.map-view', ['class' => 'proof-map'])</a>

            <div class="order-lines">
                @include('dashboard-jastip.partials.order-lines')
            </div>

            <div class="sheet-actions !mt-[10px] !gap-3">
                <a href="{{ route('dashboard-jastip.chat-inside-pov-seller') }}" class="btn btn-outline">Hubungi Pembeli</a>
                <a href="{{ route('dashboard-jastip.popup-pembayaran-detail-pesanan') }}" class="btn btn-soft-brand">Bukti Pembayaran</a>
            </div>
        </div>
    </div>
@endsection
