{{-- Figma: 6.1 Detail Jastip — Calon Pembeli (226:7598) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Calon Pembeli')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip'])

    <main class="flex flex-col gap-[6px] px-4">
        @foreach (['Joko Santoso', 'Siti Aminah', 'Andi Prasetyo', 'Rina Kusuma', 'Budi Hartono', 'Dewi Lestari', 'Agus Setiawan'] as $nama)
            @include('dashboard-jastip.partials.item-jastip', ['nama' => $nama])
        @endforeach

        <a href="{{ route('dashboard-jastip.dashboard-jastip') }}" class="close-jastip">Tutup Jastip</a>
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'calon'])
@endsection
