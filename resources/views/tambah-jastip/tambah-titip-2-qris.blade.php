{{-- Figma: 1.3.2 Tambah Titip — QRIS & rekening terisi (206:2990) --}}
@extends('layouts.app')

@section('title', 'Buat Titian')

@push('page-css')
    @vite(['resources/css/pages/pembayaran.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Buat Titian', 'small' => true])

    @php
        $rekening = [['BNI', '5052626888'], ['ShopeePay', '95955585855'], ['Gopay', '0859441252658']];
    @endphp

    <main class="pay-card mt-2">
        <h2 class="pay-card__title">Tambahkan QRIS</h2>
        <div class="pay-qris pay-qris--tall !mt-3"><img src="{{ asset('images/qris.png') }}" alt="QRIS Pribadi"></div>

        <div class="pay-accounts !mt-[14px]">
            @foreach ($rekening as [$bank, $nomor])
                <div class="pay-account"><span>{{ $bank }}</span><span>{{ $nomor }}</span></div>
            @endforeach
        </div>

        <div class="pay-actions"><a href="{{ route('tambah-titip-3') }}" class="btn btn-primary">Lanjut</a></div>
    </main>
@endsection
