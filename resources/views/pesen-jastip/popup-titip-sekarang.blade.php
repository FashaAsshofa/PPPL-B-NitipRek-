{{-- Figma: 1.2 Pesen Jastip — PopUp "Titip sekarang" (202:2724) --}}
@extends('layouts.app')

@section('title', 'Titip Sekarang')
@section('hide_status_bar', true)
@section('statis', true)

@push('page-css')
    @vite(['resources/css/pages/popup.css', 'resources/css/pages/detail-jastip.css'])
@endpush

@section('content')
    @php
        // Dari PesananController@show_kustomisasi ($jastip, $itemJastipTersedia).
        // Tanpa data (rute pratinjau lama), tampilan statis tetap dipakai.
        $adaData = isset($jastip);

        if ($adaData) {
            $menu = $itemJastipTersedia->map(fn ($item) => [
                $item->nama_item,
                'Rp.'.number_format((float) $item->harga, 0, ',', '.'),
                $item->id,
            ])->all();
            $alamat = auth()->user()->alamatPengantaran()->latest('id')->first();
            $teksAlamat = $alamat ? $alamat->detail_alamat : 'Belum ada alamat pengantaran';
            $ongkir = 'Rp.'.number_format((float) $jastip->biaya_jasa, 0, ',', '.');
        } else {
            $menu = [['Nasi Goreng Spesial', 'Rp.15.000', 0], ['Ayam Goreng Bakar', 'Rp.15.000', 0], ['Es Jeruk Nawar', 'Rp.5.000', 0], ['Es Teh Nawar', 'Rp.5.000', 0]];
            $teksAlamat = 'Jl. Tegal Mulyorejo Baru 99';
            $ongkir = 'Rp.2.000';
        }
    @endphp

    {{-- Halaman Detail Jastip tetap tampil di belakang popup. --}}
    @include('pesen-jastip.partials.detail-jastip')

    <div class="overlay overlay--atas">
        @include('components.pesan')
        @if ($adaData)
            <form class="sheet !pt-4" action="{{ route('pesanan.store') }}" method="post" id="form-titip">
                @csrf
                <input type="hidden" name="postingan_jastip_id" value="{{ $jastip->id }}">
        @else
            <form class="sheet !pt-4" action="{{ route('pesen-jastip.bayar-jastip') }}" method="get" id="form-titip">
        @endif
            @foreach ($menu as $i => [$nama, $harga, $itemId])
                <div class="order-item" data-baris>
                    <span class="order-item__name">{{ $nama }}</span>
                    <span class="order-item__price">{{ $harga }}</span>
                    @if ($adaData)
                        <input type="hidden" name="items[{{ $i }}][item_jastip_id]" value="{{ $itemId }}" disabled data-field>
                        <input type="hidden" name="items[{{ $i }}][jumlah]" value="0" disabled data-field data-jumlah>
                        <input type="hidden" name="items[{{ $i }}][catatan]" value="" disabled data-field data-catatan>
                    @endif
                    <div class="order-stepper">
                        <button type="button" aria-label="Kurangi" data-kurangi>@include('components.icon', ['name' => 'minus', 'class' => 'size-[14px]'])</button>
                        <span class="w-[9px] text-center font-medium" data-tampil>0</span>
                        <button type="button" aria-label="Tambah" data-tambah>@include('components.icon', ['name' => 'plus', 'class' => 'size-[14px]'])</button>
                    </div>
                </div>
            @endforeach

            <label class="order-note"><input type="text" placeholder="Ada Catatan?..." class="w-full bg-transparent placeholder:text-mute" id="catatan-umum" name="catatan_umum"></label>

            <div class="order-address">
                @include('components.icon', ['name' => 'pin', 'class' => 'size-4 text-brand'])
                @if ($adaData)
                    {{-- Bisa diisi langsung: pembeli baru belum punya alamat tersimpan. --}}
                    <input name="alamat" class="w-full bg-transparent" placeholder="Alamat pengantaran" value="{{ old('alamat', $alamat?->detail_alamat) }}" required>
                @else
                    <span>{{ $teksAlamat }}</span>
                @endif
            </div>

            <div class="order-ongkir"><span>Harga Ongkir</span><span>{{ $ongkir }}</span></div>

            <button type="submit" class="btn btn-primary btn-lg">Titip sekarang</button>
        </form>
    </div>

    @if ($adaData)
        <script>
            // Stepper jumlah. Baris dengan jumlah 0 tidak dikirim (field dibiarkan disabled).
            (function () {
                var form = document.getElementById('form-titip');
                var barisList = form.querySelectorAll('[data-baris]');

                barisList.forEach(function (baris) {
                    var tampil = baris.querySelector('[data-tampil]');
                    var jumlah = baris.querySelector('[data-jumlah]');

                    function set(n) {
                        n = Math.max(0, n);
                        tampil.textContent = n;
                        jumlah.value = n;
                    }

                    baris.querySelector('[data-tambah]').addEventListener('click', function () { set(parseInt(jumlah.value, 10) + 1); });
                    baris.querySelector('[data-kurangi]').addEventListener('click', function () { set(parseInt(jumlah.value, 10) - 1); });
                });

                form.addEventListener('submit', function (e) {
                    var catatan = document.getElementById('catatan-umum').value;
                    var dipilih = 0;

                    barisList.forEach(function (baris) {
                        var terpilih = parseInt(baris.querySelector('[data-jumlah]').value, 10) > 0;
                        baris.querySelectorAll('[data-field]').forEach(function (f) { f.disabled = ! terpilih; });
                        baris.querySelector('[data-catatan]').value = catatan;
                        if (terpilih) { dipilih++; }
                    });

                    if (dipilih === 0) {
                        e.preventDefault();
                    }
                });
            })();
        </script>
    @endif
@endsection
