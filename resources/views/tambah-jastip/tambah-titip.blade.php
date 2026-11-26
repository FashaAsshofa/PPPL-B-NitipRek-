{{-- Figma: 1.3 Tambah Titip (202:2132) --}}
@extends('layouts.app')

@section('title', 'Buat Titian')

@push('page-css')
    @vite(['resources/css/pages/form-titip.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Buat Titian', 'small' => true])

    @include('components.form-titip-empty', [
        'aksi' => '<a href="'.route('tambah-jastip.popup-template').'" class="btn btn-outline">Template Jastip</a><a href="'.route('tambah-titip-1').'" class="btn btn-primary">Lanjut</a>',
    ])

    <div class="form-tags form-tags--outside">
        @foreach (['Makanan', 'Minuman', 'Jajanan'] as $tag)
            <span class="chip">{{ $tag }}</span>
        @endforeach
    </div>
@endsection
