{{-- Figma: 1.2 Pesen Jastip — Notifikasi "Jasti telah di ACC!" (235:5528) --}}
@extends('layouts.app')

@section('title', 'Notifikasi')
@section('hide_status_bar', true)
@section('screen_class', '!max-w-none !bg-[#444] !min-h-0')

@push('page-css')
    @vite(['resources/css/pages/notifikasi.css'])
@endpush

@section('content')
    <a href="{{ route('pesen-jastip.acc') }}" class="notif">
        <div class="notif__avatar"><img src="{{ asset('images/maskot-tunggu.png') }}" alt=""></div>
        <div class="flex-1">
            <div class="notif__head">
                <h2 class="notif__title">Jasti telah di ACC!</h2>
                <span class="notif__time">Hari ini, 07.12 AM</span>
            </div>
            <p class="notif__body">Jastiper sudah mengonfirmasi pesanan kamu</p>
            <p class="notif__from">Budi Mulyadi</p>
        </div>
    </a>
@endsection
