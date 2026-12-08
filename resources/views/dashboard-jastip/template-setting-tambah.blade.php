{{-- Figma: 6.1 Template Setting — tambah template (431:5355) --}}
@extends('layouts.app')

@section('title', 'Tambah Template Jastip')

@push('page-css')
@vite(['resources/css/pages/form-titip.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Template Jastip'])

<style>
    .nr-row { display:flex; gap:8px; align-items:center; padding:6px 0; }
    .nr-row input { flex:1; min-width:0; border:0; background:transparent; outline:0; padding:8px 0; }
    .nr-label { font-weight:600; margin:10px 0 2px; }
    .nr-err { color:#c0392b; font-size:13px; margin-bottom:8px; }
</style>

<form class="form-card" method="POST" action="{{ route('template.store') }}" id="form-template">
    @csrf

    @if ($errors->any())
        <div class="nr-err">
            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <input type="text" name="judul" class="form-title" placeholder="Tambahkan judul...." value="{{ old('judul') }}" required>
    <div class="form-sep"></div>
    <textarea name="deskripsi" class="form-desc" placeholder="Tambahkan deskripsi....">{{ old('deskripsi') }}</textarea>

    <div class="form-sep"></div>
    <div class="nr-label">Menu</div>
    <div id="menu-list" class="nr-dyn">
        @foreach (old('menu', [['nama_produk' => '', 'harga' => '']]) as $i => $m)
            <div class="nr-row">
                <input type="text" name="menu[{{ $i }}][nama_produk]" value="{{ $m['nama_produk'] ?? '' }}" placeholder="Nama menu">
                <input type="number" name="menu[{{ $i }}][harga]" value="{{ $m['harga'] ?? '' }}" min="0" placeholder="Harga">
            </div>
        @endforeach
    </div>
    <button type="button" id="tambah-menu" class="field-row field-row--hint form-row">
        <span>Tambahkan menu</span>
        @include('components.icon', ['name' => 'plus', 'class' => 'field-row__plus size-[15px]'])
    </button>

    <div class="form-sep"></div>
    <div class="nr-label">Lokasi</div>
    <div id="lokasi-list" class="nr-dyn">
        @foreach (old('lokasi', ['']) as $lok)
            <div class="nr-row"><input type="text" name="lokasi[]" value="{{ $lok }}" placeholder="Nama lokasi"></div>
        @endforeach
    </div>
    <button type="button" id="tambah-lokasi" class="field-row field-row--hint form-row">
        <span>Tambahkan lokasi</span>
        @include('components.icon', ['name' => 'plus', 'class' => 'field-row__plus size-[15px]'])
    </button>

    <div class="form-sep"></div>
    <div class="nr-label">Harga ongkir</div>
    <div class="nr-row"><input type="number" name="ongkir" value="{{ old('ongkir') }}" min="0" placeholder="Contoh: 3000" required></div>

    <div class="form-sep"></div>
    <div class="nr-label">Batas waktu jastip (jam)</div>
    <div class="nr-row"><input type="time" name="batas_waktu" value="{{ old('batas_waktu') }}"></div>

    <div class="form-sep"></div>
    <div class="nr-label">Tag item</div>
    <div class="nr-row"><input type="text" name="tag" value="{{ old('tag') }}" placeholder="Contoh: makanan"></div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Simpan Template</button>
    </div>
</form>

<script>
(function () {
    var menuIdx = document.querySelectorAll('#menu-list .nr-row').length;

    document.getElementById('tambah-menu').addEventListener('click', function () {
        var row = document.createElement('div');
        row.className = 'nr-row';
        row.innerHTML =
            '<input type="text" name="menu[' + menuIdx + '][nama_produk]" placeholder="Nama menu">' +
            '<input type="number" name="menu[' + menuIdx + '][harga]" min="0" placeholder="Harga">';
        document.getElementById('menu-list').appendChild(row);
        menuIdx++;
    });

    document.getElementById('tambah-lokasi').addEventListener('click', function () {
        var row = document.createElement('div');
        row.className = 'nr-row';
        row.innerHTML = '<input type="text" name="lokasi[]" placeholder="Nama lokasi">';
        document.getElementById('lokasi-list').appendChild(row);
    });

    // Buang baris kosong sebelum dikirim supaya tidak gagal validasi.
    document.getElementById('form-template').addEventListener('submit', function () {
        document.querySelectorAll('.nr-dyn .nr-row').forEach(function (row) {
            var kosong = Array.prototype.every.call(row.querySelectorAll('input'), function (i) { return !i.value.trim(); });
            if (kosong) row.remove();
        });
    });
})();
</script>
@endsection