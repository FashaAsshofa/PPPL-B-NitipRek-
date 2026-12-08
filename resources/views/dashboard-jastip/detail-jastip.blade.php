{{-- Figma: 6.2 Detail Jastip --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Detail')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip'])

    <main class="summary-card">
        <h2 class="summary-card__title">{{ optional($jastip ?? null)->judul ?? 'Keliling Keputih' }}</h2>
        <p class="summary-card__desc">{{ optional($jastip ?? null)->deskripsi ?? 'Jalan2 keliling keputih sambil buka jastip' }}</p>
        @include('components.summary-body', [
            'menuItems' => $daftarItem ?? optional($jastip ?? null)->itemJastip ?? collect(),
            'ongkir' => isset($jastip) ? 'Rp. ' . number_format((float) $jastip->biaya_jasa, 0, ',', '.') : null,
            'batasWaktu' => isset($jastip) && $jastip->deadline ? $jastip->deadline->format('H.i') : null,
            'lokasiList' => optional($jastip ?? null)->lokasiPostinganJastip ?? collect(),
        ])
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'detail', 'jastipId' => optional($jastip ?? null)->id])
@endsection
