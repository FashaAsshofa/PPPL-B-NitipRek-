{{-- Figma: 1.4 Tunggu (213:3552) --}}
@extends('layouts.app')

@section('title', 'Menunggu Konfirmasi')

@push('page-css')
    @vite(['resources/css/pages/status.css'])
@endpush

@section('content')
    @include('components.status-screen', ['maskot' => 'tunggu', 'judul' => 'Menunggu Konfirmasi<br>Jastiper....', 'tujuan' => route('timeline.index')])
@endsection
