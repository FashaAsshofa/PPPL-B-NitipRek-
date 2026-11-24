{{-- Figma: Group 83 — peta lokasi pembeli (200:2127) --}}
@extends('layouts.app')

@section('title', 'Peta Pembeli')
@section('hide_status_bar', true)
@section('screen_class', '!max-w-[456px] !min-h-0')

@push('page-css')
    @vite(['resources/css/pages/peta.css'])
@endpush

@section('content')
    @include('components.map-view', ['class' => 'aspect-[1368/1437]'])
@endsection
