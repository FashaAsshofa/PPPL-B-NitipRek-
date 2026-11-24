{{-- Figma: 6.2 Detail Jastip (226:8908) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Detail')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip'])

    <main class="summary-card">
        <h2 class="summary-card__title">Keliling Keputih</h2>
        <p class="summary-card__desc">Jalan2 keliling keputih sambil buka jastip</p>
        @include('components.summary-body')
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'detail'])
@endsection
