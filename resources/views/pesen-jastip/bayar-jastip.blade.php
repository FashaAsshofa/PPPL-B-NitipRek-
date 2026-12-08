{{-- Figma: 1.3 Bayar Jastip (211:2835) --}}
@extends('layouts.app')

@section('title', 'Pembayaran')

@push('page-css')
@vite(['resources/css/pages/pembayaran.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Pembayaran'])

@php
    $qris = $daftarMetodePembayaran->firstWhere('jenis', 'qris');
    $transfer = $daftarMetodePembayaran->where('jenis', 'transfer');
@endphp

<main class="pay-card">
    <div style="display:flex;justify-content:space-between;font-weight:700;margin-bottom:12px">
        <span>Total bayar</span>
        <span>Rp. {{ number_format($totalBayar, 0, ',', '.') }}</span>
    </div>

    <h2 class="pay-card__title">QRIS Seller</h2>
    <div class="pay-qris">
        @if ($qris && $qris->gambar_qris)
            <img src="{{ asset('storage/' . $qris->gambar_qris) }}" alt="QRIS Seller">
        @else
            <p style="padding:1rem;text-align:center">QRIS belum tersedia, silakan transfer ke rekening di bawah.</p>
        @endif
    </div>

    <div class="pay-accounts">
        @forelse ($transfer as $m)
            @php $bagian = explode(' - ', $m->nomor_rekening ?? '', 2); @endphp
            <div class="pay-account">
                <span>{{ count($bagian) === 2 ? $bagian[0] : $m->nama_penerima }}</span>
                <span>{{ count($bagian) === 2 ? $bagian[1] : $m->nomor_rekening }}</span>
            </div>
        @empty
            <p>Belum ada rekening.</p>
        @endforelse
    </div>

    <div class="pay-actions">
        <a href="{{ route('pembayaran.bukti', $pesanan->id) }}" class="btn btn-primary">Upload Bukti Pembayaran</a>
    </div>
</main>
@endsection