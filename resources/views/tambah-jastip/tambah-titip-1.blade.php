{{-- Figma: 1.3.1 Tambah Titip (205:2690) — terisi dari template --}}
@extends('layouts.app')

@section('title', 'Buat Titian')

@push('page-css')
@vite(['resources/css/pages/form-titip.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Buat Titian', 'small' => true])
@include('components.form-jastip')
@endsection