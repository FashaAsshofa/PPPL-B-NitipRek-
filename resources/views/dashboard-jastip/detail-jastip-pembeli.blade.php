{{-- Figma: 6.2 Detail Jastip — Pembeli (226:8559) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Pembeli')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip'])

    @php
        $pesanan = [
            ['Joko Slamet', '07.12', 'Belum', 'Asrama ITS Gedung Z Kamar 203', [['Sop Buah Nangka', 1, 'Rp. 15.000'], ['Risol Durian', 1, 'Rp. 15.000'], ['Kelinci Bakar', 1, 'Rp. 15.000']], 'Rp. 45.000'],
            ['Siti Rahma', '08.30', 'Belum', 'Asrama ITS Gedung Z Kamar 204', [['Kue Cubir', 2, 'Rp. 20.000'], ['Ayam Penyet', 1, 'Rp. 25.000'], ['Nasi Goreng Spesial', 1, 'Rp. 30.000']], 'Rp. 45.000'],
            ['Ani Wijaya', '09.15', 'Belum', 'Asrama ITS Gedung Z Kamar 101', [['Pisang Goreng', 4, 'Rp. 12.000'], ['Nasi Ayam', 2, 'Rp. 50.000'], ['Capcay', 1, 'Rp. 35.000']], 'Rp. 97.000'],
            ['Budi Santoso', '09.00', 'Selesai', 'Asrama ITS Gedung Z Kamar 103', [['Roti Bakar', 3, 'Rp. 15.000'], ['Sate Ayam', 2, 'Rp. 40.000'], ['Mie Goreng', 1, 'Rp. 25.000']], 'Rp. 80.000'],
            ['Dewi Lestari', '09.30', 'Selesai', 'Asrama ITS Gedung Z Kamar 205', [['Es Teh', 5, 'Rp. 10.000'], ['Ikan Bakar', 1, 'Rp. 45.000'], ['Tahu Tempe', 2, 'Rp. 20.000']], 'Rp. 75.000'],
        ];
    @endphp

    <main class="flex flex-col gap-[6px] px-4 pb-[70px]">
        @foreach ($pesanan as [$nama, $jam, $status, $alamat, $baris, $total])
            <a href="{{ route('dashboard-jastip.popup-alamat-pembeli-detail-pesanan') }}" class="order-card">
                <div class="order-card__head">
                    <h2 class="order-card__name">{{ $nama }}</h2>
                    <div class="order-card__meta">
                        <span class="order-card__time">Hari ini, {{ $jam }} AM</span>
                        <span class="badge badge-status {{ $status === 'Belum' ? 'badge-dark' : 'badge-ok' }}">{{ $status }}</span>
                    </div>
                </div>
                <div class="order-card__addr">
                    @include('components.icon', ['name' => 'pin', 'class' => 'size-[17px] text-brand'])
                    <span>{{ $alamat }}</span>
                </div>
                <div class="order-card__lines">
                    @foreach ($baris as [$item, $qty, $harga])
                        <div class="order-card__line"><span>{{ $item }}</span><span>{{ $qty }}</span><span>{{ $harga }}</span></div>
                    @endforeach
                </div>
                <div class="order-card__total"><span class="rp">Rp</span><span>{{ $total }}</span></div>
                <div class="order-card__chevron">@include('components.icon', ['name' => 'chevron-right', 'class' => 'size-[15px]'])</div>
            </a>
        @endforeach
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'pembeli'])
@endsection
