{{-- Figma: 6.2 Detail Jastip (226:8908) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Detail')

@push('page-css')
@vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Dashboard Jastip'])

@php $rp = fn ($n) => 'Rp. ' . number_format($n, 0, ',', '.'); @endphp

<main class="summary-card">
    <h2 class="summary-card__title">{{ $jastip->judul }}</h2>
    <p class="summary-card__desc">{{ $jastip->deskripsi }}</p>

    <div style="margin-top:12px">
        @foreach ($daftarItem as $item)
            <div style="display:flex;justify-content:space-between;padding:4px 0">
                <span>{{ $item->nama_item }}</span><span>{{ $rp($item->harga) }}</span>
            </div>
        @endforeach
        <hr style="margin:8px 0;opacity:.2">
        <div style="display:flex;justify-content:space-between;padding:4px 0">
            <span>Ongkir</span><span>{{ $rp($jastip->biaya_jasa) }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:4px 0">
            <span>Lokasi</span><span>{{ $jastip->lokasiPostinganJastip->pluck('nama_lokasi')->join(', ') }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:4px 0">
            <span>Batas waktu</span><span>{{ \Carbon\Carbon::parse($jastip->deadline)->locale('id')->translatedFormat('d M Y, H.i') }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:4px 0">
            <span>Status</span><span>{{ ucfirst($jastip->status_jastip) }}</span>
        </div>
    </div>
</main>
@endsection

@section('bottom')
@include('dashboard-jastip.partials.tabs-detail', ['active' => 'detail'])
@endsection