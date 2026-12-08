{{-- Figma: 6. Dashboard Jastip (220:3938) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip'])

    <main class="flex flex-col gap-3 px-4">
        @forelse ($daftarJastip ?? [] as $item)
            <a href="{{ route('dashboard.calon-pembeli', $item->id) }}" class="jastip-card">
                <span class="jastip-card__title">{{ $item->judul }}</span>
                <span class="jastip-card__time">{{ optional($item->deadline)->format('d M Y, H.i') ?? '-' }}</span>
                @include('components.icon', ['name' => 'chevron-right', 'class' => 'jastip-card__chevron size-[17px]'])
            </a>
        @empty
            <p class="px-1 text-sm text-gray-500">Belum ada jastip.</p>
        @endforelse
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-status', ['active' => $status ?? request('status', 'tersedia')])
@endsection
