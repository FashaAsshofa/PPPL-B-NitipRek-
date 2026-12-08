{{-- Figma: 6 Template Setting (431:4868) --}}
@extends('layouts.app')

@section('title', 'Template Jastip')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Template Jastip', 'back' => route('pengaturan')])
    @include('components.pesan')

    <main class="template-list">
        @forelse ($daftarTemplate as $template)
            <a href="{{ route('template.show', $template->id) }}" class="jastip-card">
                <span class="jastip-card__title">{{ $template->judul }}</span>
                <span class="jastip-card__time">{{ $template->updated_at->locale('id')->diffForHumans() }}</span>
                @include('components.icon', ['name' => 'chevron-right', 'class' => 'jastip-card__chevron size-[17px]'])
            </a>
        @empty
            <p class="text-center text-[13px] text-mute">Belum ada template.</p>
        @endforelse

        <a href="{{ route('template.create') }}" class="btn btn-primary btn-lg !text-[16px] !font-bold">Tambah Template Jastip</a>
    </main>
@endsection
