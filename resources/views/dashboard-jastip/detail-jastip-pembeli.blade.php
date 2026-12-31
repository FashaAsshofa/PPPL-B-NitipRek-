{{-- Figma: 6.2 Detail Jastip — Pembeli (226:8559) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Pembeli')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('dashboard-jastip.partials.daftar-pembeli')
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'pembeli'])
@endsection

@isset($urlHalaman)
    @push('scripts')
        <script>history.replaceState(null, '', @json($urlHalaman));</script>
    @endpush
@endisset
