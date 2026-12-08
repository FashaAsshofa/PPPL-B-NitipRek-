{{-- Figma: 1.3 / 1.3.1 Tambah Titip (202:2132, 205:2690) --}}
@extends('layouts.app')

@section('title', 'Buat Titian')
@section('statis', true)

@push('page-css')
    @vite(['resources/css/pages/form-titip.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Buat Titian', 'small' => true, 'back' => route('timeline.index')])
    @include('components.pesan')

    @php
        $nilai = fn (string $kunci, $bawaan = '') => old($kunci, $isian[$kunci] ?? $bawaan);
        $lokasi = $nilai('lokasi', ['']);
    @endphp

    <form class="form-card" method="post" action="{{ route('jastip.validasi') }}" enctype="multipart/form-data">
        @csrf
        <input type="text" name="judul" class="form-title" placeholder="Tambahkan judul...." value="{{ $nilai('judul') }}" required>
        <div class="form-sep"></div>
        <textarea name="deskripsi" class="form-desc !h-[90px]" placeholder="Tambahkan deskripsi...." required>{{ $nilai('deskripsi') }}</textarea>

        <div class="form-sep"></div>
        @foreach ($menu as $i => $item)
            <div class="form-row"><div class="field-row form-row--filled">
                <span>{{ $item['nama_produk'] }}</span>
                <span>@include('components.rupiah', ['nilai' => $item['harga']])
                    <button class="ml-2 text-danger" name="hapus_menu" value="{{ $i }}" formaction="{{ route('jastip.menu') }}" formnovalidate aria-label="Hapus {{ $item['nama_produk'] }}">✕</button>
                </span>
            </div></div>
        @endforeach
        <div class="form-pair">
            <input name="nama_produk" class="form-input" placeholder="Tambahkan menu" value="{{ old('nama_produk') }}">
            <input name="harga" class="form-input form-input--harga" type="number" min="0" placeholder="Harga">
            <button class="form-plus" formaction="{{ route('jastip.menu') }}" formnovalidate aria-label="Tambah menu">@include('components.icon', ['name' => 'plus', 'class' => 'size-[15px]'])</button>
        </div>

        <div class="form-sep"></div>
        <div data-daftar="lokasi">
            @foreach ($lokasi as $namaLokasi)
                <input name="lokasi[]" class="form-input form-row" placeholder="Lokasi" value="{{ $namaLokasi }}" data-baris required>
            @endforeach
        </div>
        <button type="button" class="field-row field-row--hint form-row" data-tambah="lokasi">
            <span>Tambahkan lokasi</span>@include('components.icon', ['name' => 'plus', 'class' => 'field-row__plus size-[15px]'])
        </button>

        <div class="form-sep"></div>
        <label class="form-label">Harga ongkir
            <input name="ongkir" type="number" min="0" class="form-input" value="{{ $nilai('ongkir') }}" required>
        </label>
        <label class="form-label">Batas waktu jastip
            <input name="batas_waktu" type="datetime-local" class="form-input" value="{{ $nilai('batas_waktu') }}" required>
        </label>
        @include('components.tag-foto', ['tag' => $nilai('tag')])
        @if (session('jastip_foto'))
            <img src="{{ asset('storage/'.session('jastip_foto')) }}" alt="Foto dari template" class="form-photo">
        @endif

        <div class="form-actions">
            <button type="button" class="btn btn-outline" onclick="document.querySelector('#template').showModal()">Template Jastip</button>
            <button type="submit" class="btn btn-primary">Lanjut</button>
        </div>
    </form>

    <dialog id="template" class="nr-sheet">
        @forelse ($daftarTemplate as $template)
            <a href="{{ route('jastip.template', $template->id) }}" class="nr-pick">{{ $template->judul }}</a>
        @empty
            <a href="{{ route('template.create') }}" class="nr-pick">Belum ada template. Buat dulu ›</a>
        @endforelse
        <form method="dialog"><button class="btn btn-soft">Tutup</button></form>
    </dialog>
@endsection
