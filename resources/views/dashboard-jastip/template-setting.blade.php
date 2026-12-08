{{-- Figma: 6 Template Setting (431:4868) --}}
@extends('layouts.app')

@section('title', 'Template Jastip')

@push('page-css')
@vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Template Jastip'])

<main class="template-list">
    @if (session('ok'))
        <div style="color:#2e7d32;font-size:14px;margin-bottom:8px">{{ session('ok') }}</div>
    @endif

    @forelse ($daftarTemplate as $t)
        <a href="{{ route('template-setting-detail') }}" class="jastip-card">
            <span class="jastip-card__title">{{ $t->judul }}</span>
            <span class="jastip-card__time">{{ $t->created_at->locale('id')->translatedFormat('d M Y, H.i') }}</span>
            @include('components.icon', ['name' => 'chevron-right', 'class' => 'jastip-card__chevron size-[17px]'])
        </a>
    @empty
        <p style="text-align:center;padding:1.5rem">Belum ada template.</p>
    @endforelse

    <a href="{{ route('template.create') }}" class="btn btn-primary btn-lg !text-[16px] !font-bold">Tambah Template Jastip</a>
</main>
@endsection