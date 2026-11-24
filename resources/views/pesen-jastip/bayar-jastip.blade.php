{{-- Figma: 1.3 Bayar Jastip (211:2835) --}}
@extends('layouts.app')

@section('title', 'Pembayaran')

@push('page-css')
    @vite(['resources/css/pages/pembayaran.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Pembayaran'])

    @php
        $rekening = [['BNI', '5052626888'], ['ShopeePay', '95955585855'], ['Gopay', '0859441252658']];
    @endphp

    <main class="pay-card">
        <h2 class="pay-card__title">QRIS Seller</h2>
        <div class="pay-qris"><img src="{{ asset('images/qris.png') }}" alt="QRIS Pribadi"></div>

        <div class="pay-accounts">
            @foreach ($rekening as [$bank, $nomor])
                <div class="pay-account"><span>{{ $bank }}</span><span>{{ $nomor }}</span></div>
            @endforeach
        </div>

        <div class="pay-actions">
            <a href="{{ route('pesen-jastip.popup-bukti-pembayaran') }}" class="btn btn-primary">Upload Bukti Pembayaran</a>
        </div>
    </main>
@endsection
