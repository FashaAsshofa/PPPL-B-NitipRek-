{{-- Figma: 6.1 Template Setting — tambah template (431:5355) --}}
@extends('layouts.app')

@section('title', 'Tambah Template Jastip')

@push('page-css')
    @vite(['resources/css/pages/form-titip.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Template Jastip'])

    @include('components.form-titip-empty', [
        'aksi' => '<a href="'.route('template-setting').'" class="btn btn-primary">Tambah Template Jastip</a>',
    ])
@endsection
