{{-- Figma: 6 Template Setting (431:4868) --}}
@extends('layouts.app')

@section('title', 'Template Jastip')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Template Jastip'])

    <main class="template-list">
        @foreach (['Keliling Keputih', 'Ayam Bang Thoyib', 'Bubub Ayam', 'Jajanan Gebang'] as $nama)
            <a href="{{ route('template-setting-detail') }}" class="jastip-card">
                <span class="jastip-card__title">{{ $nama }}</span>
                <span class="jastip-card__time">Hari ini, 07.12 AM</span>
                @include('components.icon', ['name' => 'chevron-right', 'class' => 'jastip-card__chevron size-[17px]'])
            </a>
        @endforeach

        <a href="{{ route('template-setting-tambah') }}" class="btn btn-primary btn-lg !text-[16px] !font-bold">Tambah Template Jastip</a>
    </main>
@endsection
