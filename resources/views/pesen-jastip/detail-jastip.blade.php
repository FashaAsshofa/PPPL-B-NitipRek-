{{-- Figma: 1.2 Detail Jastip (200:2345) --}}
@extends('layouts.app')

@section('title', 'Detail Jastip')

@push('page-css')
    @vite(['resources/css/pages/detail-jastip.css'])
@endpush

@section('content')
    @include('pesen-jastip.partials.detail-jastip')
@endsection
