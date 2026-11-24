{{-- Figma: 1.2 Pesen Jastip — PopUp pilih foto bukti pembayaran (212:3066) --}}
@extends('layouts.app')

@section('title', 'Pilih Bukti Pembayaran')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/popup.css'])
@endpush

@section('content')
    @include('components.gallery-sheet', ['fotos' => ['qris-pribadi.png', 'mie-ayam.png', 'martabak.png', 'bebek.png', 'nasi-goreng.png']])

    <script>
        // Pratinjau: memilih foto bukti mengarah ke halaman tunggu.
        document.querySelectorAll('.gallery-cell:not(.gallery-cell--camera)').forEach(function (foto) {
            foto.style.cursor = 'pointer';
            foto.addEventListener('click', function () { window.location.href = "{{ route('pesen-jastip.tunggu') }}"; });
        });
    </script>
@endsection
