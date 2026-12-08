{{-- Figma: 6.2 Detail JastipPembeli (226:8559) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip Pembeli')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip'])

    <main class="flex flex-col gap-[6px] px-4 pb-[70px]">
        @forelse ($daftarPembeli ?? [] as $pesanan)
            @php
                $nama = optional($pesanan->user)->name ?? '-';
                $jam = optional($pesanan->tgl_pesan)->format('H.i') ?? '-';
                $isSelesai = ($pesanan->status ?? '') === 'selesai';
                $statusLabel = $isSelesai ? 'Selesai' : 'Belum';
                $alamat = optional($pesanan->alamatPengantaran)->detail_alamat ?? '-';
                $total = 'Rp. ' . number_format((float) ($pesanan->total_bayar ?? 0), 0, ',', '.');
            @endphp
            <a href="{{ route('dashboard.alamat', $pesanan->id) }}" class="order-card">
                <div class="order-card__head">
                    <h2 class="order-card__name">{{ $nama }}</h2>
                    <div class="order-card__meta">
                        <span class="order-card__time">{{ optional($pesanan->tgl_pesan)->isToday() ? 'Hari ini' : optional($pesanan->tgl_pesan)->format('d M Y') }}, {{ $jam }}</span>
                        <span class="badge badge-status {{ $isSelesai ? 'badge-ok' : 'badge-dark' }}">{{ $statusLabel }}</span>
                    </div>
                </div>
                <div class="order-card__addr">
                    @include('components.icon', ['name' => 'pin', 'class' => 'size-[17px] text-brand'])
                    <span>{{ $alamat }}</span>
                </div>
                <div class="order-card__lines">
                    @foreach ($pesanan->itemPesanan as $item)
                        <div class="order-card__line"><span>{{ optional($item->itemJastip)->nama_item ?? '-' }}</span><span>{{ $item->jumlah }}</span><span>Rp. {{ number_format((float) ($item->subtotal ?? 0), 0, ',', '.') }}</span></div>
                    @endforeach
                </div>
                <div class="order-card__total"><span class="rp">Rp</span><span>{{ $total }}</span></div>
                <div class="order-card__chevron">@include('components.icon', ['name' => 'chevron-right', 'class' => 'size-[15px]'])</div>
            </a>
        @empty
            <p class="px-1 text-sm text-gray-500">Belum ada pembeli terverifikasi.</p>
        @endforelse
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'pembeli', 'jastipId' => optional($jastip ?? null)->id])
@endsection

