{{-- Figma: 6.1 Detail Jastip Calon Pembeli --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip Calon Pembeli')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip'])

    <main class="flex flex-col gap-[6px] px-4">
        @forelse ($daftarPesanan ?? [] as $pesanan)
            @include('dashboard-jastip.partials.item-jastip', ['pesanan' => $pesanan])
        @empty
            <p class="px-1 text-sm text-gray-500">Belum ada calon pembeli.</p>
        @endforelse

        <a href="{{ route('dashboard.jastip') }}" class="close-jastip">Tutup Jastip</a>
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'calon', 'jastipId' => optional($jastip ?? null)->id])
@endsection

