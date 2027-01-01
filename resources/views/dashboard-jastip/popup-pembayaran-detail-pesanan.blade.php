{{-- Figma: 6 Dashboard — PopUp Pembayaran / Detail Pesanan Bukti Pembayaran (235:5594) --}}
@extends('layouts.app')

@section('title', 'Detail Pesanan — Bukti Pembayaran')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/popup.css'])
@endpush

@section('content')
    <div class="overlay">
        <a href="{{ route('dashboard.calon-pembeli', $pesanan->postingan_jastip_id) }}" class="min-h-6 flex-1" aria-label="Tutup"></a>
        <div class="sheet sheet-detail !px-[21px] !pb-5">
            <h2 class="sheet__title">Detail Pesanan Bukti Pembayaran</h2>
            <p class="mb-2 text-[12px] font-semibold">{{ $pesanan->user->name }}</p>
            @if ($data_bukti_pembayaran?->bukti_bayar)
                <img src="{{ asset('storage/'.$data_bukti_pembayaran->bukti_bayar) }}" alt="Bukti transfer" class="proof-img">
            @else
                <p class="proof-img p-4 text-center text-[12px] text-mute">Belum ada bukti pembayaran.</p>
            @endif

            <div class="order-lines">
                @include('dashboard-jastip.partials.order-lines')
            </div>

            <div class="sheet-actions !mt-[10px]">
                <a href="{{ route('pembayaran.hubungi', $pesanan->user_id) }}" class="btn btn-outline">Hubungi Pembeli</a>
                {{-- UC-16: 3 Klik Verifikasi (pop-up), 3.1 Panggil method verifikasi(id_pembayaran) --}}
                @if ($pesanan->status === 'menunggu' && $data_bukti_pembayaran?->status_verifikasi === 'menunggu')
                    <form method="post" action="{{ route('pembayaran.verifikasi', $data_bukti_pembayaran->id) }}">
                        @csrf
                        <button class="btn btn-primary">Verifikasi</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
