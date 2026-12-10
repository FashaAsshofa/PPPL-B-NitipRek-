{{-- Figma: 1.3 Bayar Jastip (211:2835) --}}
@extends('layouts.app')

@section('title', 'Pembayaran')

@push('page-css')
    @vite(['resources/css/pages/pembayaran.css'])
@endpush

@section('content')
    @include('pesen-jastip.partials.bayar-jastip', ['tampilkanPesan' => true])
@endsection
