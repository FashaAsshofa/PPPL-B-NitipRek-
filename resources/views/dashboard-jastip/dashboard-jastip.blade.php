{{-- Figma: 6. Dashboard Jastip (220:3938) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip'])

    @php
        $jastip = ['Keliling Keputih', 'Ayam Bang Thoyib', 'Bubub Ayam', 'Jajanan Gebang'];
    @endphp

    <main class="flex flex-col gap-3 px-4">
        @foreach ($jastip as $nama)
            <a href="{{ route('dashboard-jastip.detail-jastip') }}" class="jastip-card">
                <span class="jastip-card__title">{{ $nama }}</span>
                <span class="jastip-card__time">Hari ini, 07.12 AM</span>
                @include('components.icon', ['name' => 'chevron-right', 'class' => 'jastip-card__chevron size-[17px]'])
            </a>
        @endforeach
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-status', ['active' => request('status', 'tersedia')])
@endsection
