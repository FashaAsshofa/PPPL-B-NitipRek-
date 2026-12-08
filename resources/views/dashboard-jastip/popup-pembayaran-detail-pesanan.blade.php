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

        @if ($dataBuktiPembayaran && $dataBuktiPembayaran->bukti_bayar)
            <img src="{{ asset('storage/' . $dataBuktiPembayaran->bukti_bayar) }}" alt="Bukti transfer" class="proof-img">
        @else
            <p style="text-align:center;padding:1rem">Belum ada bukti pembayaran.</p>
        @endif

        <div class="order-lines">
            <div style="font-weight:600;margin-bottom:4px">{{ $pesanan->user->name }}</div>
            @foreach ($pesanan->itemPesanan as $ip)
                <div style="display:flex;justify-content:space-between;padding:2px 0">
                    <span>{{ $ip->jumlah }}x {{ $ip->itemJastip->nama_item }}{{ $ip->catatan ? ' (' . $ip->catatan . ')' : '' }}</span>
                    <span>Rp. {{ number_format($ip->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div style="display:flex;justify-content:space-between;padding-top:6px;font-weight:700">
                <span>Total</span>
                <span>Rp. {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="sheet-actions !mt-[10px]">
            <a href="{{ route('pembayaran.hubungi', $pesanan->user_id) }}" class="btn btn-outline">Hubungi Pembeli</a>
            @if ($dataBuktiPembayaran && $dataBuktiPembayaran->status_verifikasi !== 'terverifikasi')
                <form method="POST" action="{{ route('pembayaran.verifikasi', $pesanan->id) }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-primary">Verifikasi</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection