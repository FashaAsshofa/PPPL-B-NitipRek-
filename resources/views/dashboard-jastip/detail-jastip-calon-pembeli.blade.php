{{-- Figma: 6.1 Detail Jastip — Calon Pembeli (226:7598) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Calon Pembeli')

@push('page-css')
@vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Dashboard Jastip'])

<main class="flex flex-col gap-[6px] px-4">
    @if (session('ok'))
        <div style="color:#2e7d32;font-size:14px;margin-bottom:6px">{{ session('ok') }}</div>
    @endif

    @forelse ($daftarPesanan as $pesanan)
        @include('dashboard-jastip.partials.item-jastip', ['pesanan' => $pesanan])
    @empty
        <p style="text-align:center;padding:1.5rem">Belum ada pembeli.</p>
    @endforelse

    <a href="{{ route('dashboard.jastip') }}" class="close-jastip">Kembali ke Dashboard</a>
</main>
@endsection

@section('bottom')
@include('dashboard-jastip.partials.tabs-detail', ['active' => 'calon'])
@endsection