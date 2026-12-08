{{-- Figma: 6. Dashboard Jastip (220:3938) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip')

@push('page-css')
@vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Dashboard Jastip'])

@php
    $status = request('status', 'tersedia');
    $petaStatus = ['tersedia' => 'buka', 'selesai' => 'tutup'];
    $tampil = collect($daftarJastip ?? [])->filter(
        fn ($j) => isset($petaStatus[$status]) && $j->status_jastip === $petaStatus[$status]
    );
@endphp

<main class="flex flex-col gap-3 px-4">
    @forelse ($tampil as $j)
        <a href="{{ route('dashboard.detail', $j->id) }}" class="jastip-card">
            <span class="jastip-card__title">{{ $j->judul }}</span>
            <span class="jastip-card__time">{{ $j->created_at->locale('id')->translatedFormat('d M Y, H.i') }}</span>
            @include('components.icon', ['name' => 'chevron-right', 'class' => 'jastip-card__chevron size-[17px]'])
        </a>
    @empty
        <p style="text-align:center;padding:1.5rem">Belum ada jastip pada kategori ini.</p>
    @endforelse
</main>
@endsection

@section('bottom')
@include('dashboard-jastip.partials.tabs-status', ['active' => $status])
@endsection