{{-- Figma: 6 Dashboard — PopUp Pembayaran / Detail Pesanan Bukti Pembayaran (235:5594) --}}
@extends('layouts.app')

@section('title', 'Detail Pesanan — Bukti Pembayaran')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/popup.css'])
@endpush

@section('content')
    <div class="overlay">
        <div class="sheet sheet-detail !px-[21px] !pb-5">
            <h2 class="sheet__title">Detail Pesanan Bukti Pembayaran</h2>
            <img src="{{ asset('images/bukti-transfer.png') }}" alt="Bukti transfer" class="proof-img">

            <div class="order-lines">
                @include('dashboard-jastip.partials.order-lines')
            </div>

            <div class="sheet-actions !mt-[10px]">
                <a href="{{ route('dashboard-jastip.chat-inside-pov-seller') }}" class="btn btn-outline">Hubungi Pembeli</a>
                <a href="{{ route('dashboard-jastip.detail-jastip-pembeli') }}" class="btn btn-primary">Verifikasi</a>
            </div>
        </div>
    </div>
@endsection
