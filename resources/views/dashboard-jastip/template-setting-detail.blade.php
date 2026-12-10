{{-- Figma: 6.2 Template Setting — detail template (431:5517) --}}
@extends('layouts.app')

@section('title', 'Detail Template Jastip')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Template Jastip', 'back' => route('template.index')])

    <main class="summary-card -mt-[6px]">
        <h2 class="summary-card__title">{{ $template->judul }}</h2>
        <p class="summary-card__desc">{{ $template->deskripsi }}</p>
        @if ($template->foto)
            <img src="{{ asset('storage/'.$template->foto) }}" alt="{{ $template->judul }}" class="summary-card__photo">
        @endif
        @include('components.ringkasan', [
            'menu' => $template->itemTemplateJastip,
            'ongkir' => $template->ongkir,
            'batas' => $template->batas_waktu ? substr($template->batas_waktu, 0, 5) : null,
            'lokasi' => $template->lokasiTemplateJastip->pluck('nama_lokasi'),
        ])

        <div class="summary-card__actions">
            <a href="{{ route('template.edit', $template->id) }}" class="btn btn-outline !text-[14px]">Edit Template</a>
            <form method="post" action="{{ route('template.destroy', $template->id) }}">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger !text-[14px]">Hapus Template</button>
            </form>
        </div>
    </main>
@endsection
