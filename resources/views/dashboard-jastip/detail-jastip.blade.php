{{-- Figma: 6.2 Detail Jastip (226:8908) --}}
{{-- 1.1.1.1.1.1.1.1: Load View detail_jastip --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Detail')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip', 'back' => route('dashboard.jastip')])

    <main class="summary-card">
        <h2 class="summary-card__title">{{ $jastip->judul }}</h2>
        <p class="summary-card__desc">{{ $jastip->deskripsi }}</p>
        @if ($jastip->foto)
            <img src="{{ asset('storage/'.$jastip->foto) }}" alt="{{ $jastip->judul }}" class="summary-card__photo">
        @endif
        @include('components.ringkasan', [
            'menu' => $daftarItem,
            'ongkir' => $jastip->biaya_jasa,
            'batas' => $jastip->deadline->locale('id')->translatedFormat('d M, H.i'),
            'lokasi' => $jastip->lokasiPostinganJastip->pluck('nama_lokasi'),
        ])
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'detail'])
@endsection
