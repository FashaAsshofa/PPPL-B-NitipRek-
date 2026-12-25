{{-- Figma: 1.5 ACC (214:2573) --}}
@extends('layouts.app')

@section('title', 'Jastip di ACC')

@push('page-css')
    @vite(['resources/css/pages/status.css'])
@endpush

@section('content')
    @include('components.status-screen', ['maskot' => 'acc', 'judul' => 'Jastip Di ACC!', 'tujuan' => isset($pesanan) ? route('pesanan.progres', $pesanan->id) : route('timeline.index')])
@endsection
