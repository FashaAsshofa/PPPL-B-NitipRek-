{{-- Figma: 6.2 Template Setting — detail template (431:5517) --}}
@extends('layouts.app')

@section('title', 'Detail Template Jastip')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Template Jastip'])

    <main class="summary-card -mt-[6px]">
        <h2 class="summary-card__title">Keliling Keputih</h2>
        <p class="summary-card__desc">Jalan2 keliling keputih sambil buka jastip</p>
        <img src="{{ asset('images/keputih-crop.png') }}" alt="Keliling Keputih" class="summary-card__photo">
        @include('components.summary-body')

        <div class="summary-card__actions">
            <a href="{{ route('template-setting-tambah') }}" class="btn btn-outline !text-[14px]">Edit Template</a>
            <a href="{{ route('template-setting') }}" class="btn btn-outline-danger !text-[14px]">Hapus Template</a>
        </div>
    </main>
@endsection
