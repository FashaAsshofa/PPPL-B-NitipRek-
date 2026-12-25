{{-- Figma: 6.1 Template Setting — tambah template (431:5355). Dipakai juga untuk edit. --}}
@extends('layouts.app')

@section('title', $template ? 'Edit Template Jastip' : 'Tambah Template Jastip')
@section('statis', true)

@push('page-css')
    @vite(['resources/css/pages/form-titip.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Template Jastip', 'back' => route('template.index')])
    @include('components.pesan')

    @php
        $menu = old('menu', $template?->itemTemplateJastip->map(fn ($i) => ['nama_produk' => $i->nama_item, 'harga' => (float) $i->harga])->all() ?? [[]]);
        $lokasi = old('lokasi', $template?->lokasiTemplateJastip->pluck('nama_lokasi')->all() ?? ['']);
    @endphp

    <form class="form-card" method="post" enctype="multipart/form-data"
          action="{{ $template ? route('template.update', $template->id) : route('template.store') }}">
        @csrf
        @if ($template) @method('PUT') @endif
        <input type="hidden" name="form_token" value="{{ \Illuminate\Support\Str::uuid() }}">

        <input type="text" name="judul" class="form-title" placeholder="Tambahkan judul...." value="{{ old('judul', $template?->judul) }}" required>
        <div class="form-sep"></div>
        <textarea name="deskripsi" class="form-desc !h-[90px]" placeholder="Tambahkan deskripsi....">{{ old('deskripsi', $template?->deskripsi) }}</textarea>

        <div class="form-sep"></div>
        <div data-daftar="menu">
            @foreach (array_values($menu) as $i => $item)
                <div class="form-pair" data-baris>
                    <input name="menu[{{ $i }}][nama_produk]" class="form-input" placeholder="Nama menu" value="{{ $item['nama_produk'] ?? '' }}" required>
                    <input name="menu[{{ $i }}][harga]" class="form-input form-input--harga" type="number" min="0" placeholder="Harga" value="{{ $item['harga'] ?? '' }}" required>
                </div>
            @endforeach
        </div>
        <button type="button" class="field-row field-row--hint form-row" data-tambah="menu">
            <span>Tambahkan menu</span>@include('components.icon', ['name' => 'plus', 'class' => 'field-row__plus size-[15px]'])
        </button>

        <div class="form-sep"></div>
        <div data-daftar="lokasi">
            @foreach (array_values($lokasi) as $nama)
                <input name="lokasi[]" class="form-input form-row" placeholder="Lokasi" value="{{ $nama }}" data-baris required>
            @endforeach
        </div>
        <button type="button" class="field-row field-row--hint form-row" data-tambah="lokasi">
            <span>Tambahkan lokasi</span>@include('components.icon', ['name' => 'plus', 'class' => 'field-row__plus size-[15px]'])
        </button>

        <div class="form-sep"></div>
        <label class="form-label">Harga ongkir
            <input name="ongkir" type="number" min="0" class="form-input" value="{{ old('ongkir', $template ? (float) $template->ongkir : '') }}" required>
        </label>
        <label class="form-label">Batas waktu jastip
            <input name="batas_waktu" type="time" class="form-input" value="{{ old('batas_waktu', substr((string) $template?->batas_waktu, 0, 5)) }}">
        </label>
        @include('components.tag-foto', ['tag' => old('tag', $template?->tag)])

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $template ? 'Simpan Template' : 'Tambah Template Jastip' }}</button>
        </div>
    </form>
@endsection
