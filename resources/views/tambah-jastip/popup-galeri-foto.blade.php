{{-- Figma: 1.3 Tambah Jastip — PopUp galeri foto (235:5663) --}}
@extends('layouts.app')

@section('title', 'Pilih Foto')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/popup.css'])
@endpush

@section('content')
    @include('components.gallery-sheet', ['fotos' => ['qris-pribadi.png', 'keputih.png', 'martabak.png', 'bebek.png', 'nasi-goreng.png']])
@endsection
