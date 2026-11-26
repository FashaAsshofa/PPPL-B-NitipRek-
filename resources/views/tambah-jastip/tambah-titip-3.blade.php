{{-- Figma: 1.3.3 Tambah Titip — berhasil diposting (211:2384) --}}
@extends('layouts.app')

@section('title', 'Jastip Berhasil Diposting')

@push('page-css')
    @vite(['resources/css/pages/status.css'])
@endpush

@section('content')
    @include('components.status-screen', ['maskot' => 'berhasil', 'judul' => 'Jastip berhasil<br>diposting!', 'class' => 'status-page--berhasil', 'tujuan' => route('tambah-jastip.timeline-baru')])
@endsection
