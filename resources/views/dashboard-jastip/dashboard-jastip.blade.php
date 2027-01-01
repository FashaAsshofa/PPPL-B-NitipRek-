{{-- Figma: 6. Dashboard Jastip (220:3938) --}}
{{-- 2.1.1.1.1.1: Load view dashboard_jastip --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip', 'back' => route('pengaturan')])

    <main class="flex flex-col gap-3 px-4">
        @forelse ($daftarJastip as $jastip)
            {{-- 1: Pilih Jastip --}}
            <a href="{{ route('dashboard.calon-pembeli', $jastip->id) }}" class="jastip-card">
                <span class="jastip-card__title">{{ $jastip->judul }}</span>
                <span class="jastip-card__time">{{ $jastip->created_at?->locale('id')->diffForHumans() }}</span>
                @include('components.icon', ['name' => 'chevron-right', 'class' => 'jastip-card__chevron size-[17px]'])
            </a>
        @empty
            <p class="p-4 text-center text-[13px] text-mute">Tidak ada jastip di tab ini.</p>
        @endforelse
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-status', ['active' => $status])
@endsection
