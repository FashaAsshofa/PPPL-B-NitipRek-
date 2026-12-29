{{-- Figma: 1.2 Pesen Jastip — PopUp pilih foto bukti pembayaran (212:3066) --}}
@extends('layouts.app')

@section('title', 'Pilih Bukti Pembayaran')
@section('hide_status_bar', true)
@section('statis', true)

@push('page-css')
    @vite(['resources/css/pages/popup.css', 'resources/css/pages/pembayaran.css'])
@endpush

@section('content')
    @if (isset($pesanan))
        {{-- Dari PembayaranController@show_pilih_foto ($pesanan): form unggah bukti pembayaran. --}}
        @php
            $daftarMetode = $pesanan->postinganJastip->metodePembayaran;
            // Revisi tampilan pembayaran (Anggi): daftar rekening tujuan transfer dari model.
            $rekening = $pesanan->postinganJastip->daftarRekeningTransfer();
        @endphp
        {{-- Halaman Pembayaran tetap tampil di belakang popup. --}}
        @include('pesen-jastip.partials.bayar-jastip')

        <div class="overlay overlay--atas">
            @include('components.pesan')
            <form class="sheet !pt-5 !pb-5" action="{{ route('pembayaran.store', $pesanan->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="gallery-head">
                    @include('components.icon', ['name' => 'camera', 'class' => 'size-[17px]'])
                    <span>Bukti Pembayaran</span>
                </div>

                @if ($daftarMetode->count() > 1)
                    <label class="order-note">
                        <select name="metode_pembayaran_id" class="w-full bg-transparent">
                            @foreach ($daftarMetode as $metode)
                                <option value="{{ $metode->id }}">{{ $metode->jenis === 'qris' ? 'QRIS' : $metode->nomor_rekening }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif

                {{-- Revisi tampilan pembayaran (Anggi): nomor rekening tujuan transfer ditampilkan juga di dalam popup sebelum memilih foto bukti. --}}
                <div class="pay-accounts !mt-0 !mb-3">
                    @foreach ($rekening as [$bank, $nomor])
                        <div class="pay-account"><span>{{ $bank }}</span><span>{{ $nomor }}</span></div>
                    @endforeach
                </div>

                <label class="order-note">
                    <input type="file" name="bukti_bayar" accept="image/png,image/jpeg" required class="w-full">
                </label>

                <button type="submit" class="btn btn-primary btn-lg">Kirim Bukti</button>
            </form>
        </div>
    @else
        @include('components.gallery-sheet', ['fotos' => ['qris-pribadi.png', 'mie-ayam.png', 'martabak.png', 'bebek.png', 'nasi-goreng.png']])

        <script>
            // Pratinjau: memilih foto bukti mengarah ke halaman tunggu.
            document.querySelectorAll('.gallery-cell:not(.gallery-cell--camera)').forEach(function (foto) {
                foto.style.cursor = 'pointer';
                foto.addEventListener('click', function () { window.location.href = "{{ route('pesen-jastip.tunggu') }}"; });
            });
        </script>
    @endif
@endsection
