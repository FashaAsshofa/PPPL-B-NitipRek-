{{-- Figma: 1.3.1 Tambah Titip — dengan foto (213:3452) --}}
@extends('layouts.app')

@section('title', 'Buat Titian')

@push('page-css')
    @vite(['resources/css/pages/form-titip.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Buat Titian', 'small' => true])
    @include('components.form-titip-filled', ['foto' => 'keputih-crop.png'])
@endsection
