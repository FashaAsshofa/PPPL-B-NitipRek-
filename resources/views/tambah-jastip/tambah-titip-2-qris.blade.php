{{-- Figma: 1.3.2 Tambah Titip — QRIS dan rekening --}}
@extends('layouts.app')

@section('title', 'Buat Titian')
@section('statis', true)

@push('page-css')
    @vite(['resources/css/pages/pembayaran.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Buat Titian', 'small' => true, 'back' => route('jastip.create')])
    @include('components.pesan')

    <main class="pay-card mt-2">
        <h2 class="pay-card__title">Tambahkan QRIS</h2>
        <form method="post" action="{{ route('jastip.store') }}" enctype="multipart/form-data">
            @csrf
            <label class="block cursor-pointer">
            <div class="pay-qris pay-qris--tall !mt-3"><img src="{{ asset('storage/'.$gambar_qris) }}" alt="QRIS" class="!static !h-full !w-full object-contain"></div>
            <span class="mt-2 block text-center text-[11px] text-brand">Ganti QRIS</span>
                <input type="file" name="file_qris" accept="image/*" class="sr-only" data-aksi="{{ route('jastip.qris') }}" onchange="this.form.action = this.dataset.aksi; this.form.submit()">
            </label>
        @include('components.rekening')
        </form>
    </main>
@endsection
