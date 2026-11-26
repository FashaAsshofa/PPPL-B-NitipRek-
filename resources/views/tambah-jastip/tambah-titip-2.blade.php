{{-- Figma: 1.3.2 Tambah Titip — QRIS kosong (206:2791) --}}
@extends('layouts.app')

@section('title', 'Buat Titian')

@push('page-css')
    @vite(['resources/css/pages/pembayaran.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Buat Titian', 'small' => true])

    <main class="pay-card mt-2">
        <h2 class="pay-card__title">Tambahkan QRIS</h2>

        <a href="{{ route('tambah-titip-2-qris') }}" class="pay-qris--empty !mt-3" aria-label="Unggah QRIS">
            <span>@include('components.icon', ['name' => 'image', 'class' => 'size-[44px]'])</span>
        </a>

        <button type="button" class="field-row field-row--bold mt-[14px] !h-10 !text-[14px]">
            <span>Tambahkan Bank/e-Wallet</span>
            @include('components.icon', ['name' => 'plus', 'class' => 'field-row__plus size-[15px]'])
        </button>

        <div class="pay-actions"><a href="{{ route('tambah-titip-2-qris') }}" class="btn btn-primary">Lanjut</a></div>
    </main>
@endsection
