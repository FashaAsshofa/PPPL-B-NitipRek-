{{-- Metode pembayaran: QRIS dan bank/e-wallet --}}
@extends('layouts.app')

@section('title', 'Buat Titipan')

@push('page-css')
@vite(['resources/css/pages/pembayaran.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Buat Titipan', 'small' => true])

<main class="pay-card mt-2">
    @if ($errors->any())
        <div style="color:#c0392b;font-size:13px;margin-bottom:8px">
            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <h2 class="pay-card__title">Tambahkan QRIS</h2>
    <form method="POST" action="{{ route('jastip.qris') }}" enctype="multipart/form-data" style="margin:8px 0 16px">
        @csrf
        <input type="file" name="gambar_qris" accept="image/*" required>
        <button type="submit" class="btn btn-soft" style="margin-top:8px">Unggah QRIS</button>
    </form>

    <h2 class="pay-card__title">Tambahkan Bank / e-Wallet</h2>
    <form method="POST" action="{{ route('jastip.bank') }}" style="margin:8px 0 16px">
        @csrf
        <input type="text" name="nama_bank" placeholder="Nama bank / e-wallet (mis. BCA, DANA)" required style="width:100%;padding:8px 0">
        <input type="text" name="no_rekening" placeholder="Nomor rekening / nomor HP" required style="width:100%;padding:8px 0">
        <button type="submit" class="btn btn-soft" style="margin-top:8px">Tambahkan</button>
    </form>

    <h2 class="pay-card__title">Metode pembayaran</h2>
    <div style="margin:8px 0 16px">
        @forelse (($list_metode ?? []) as $m)
            <div style="padding:6px 0">
                @if (($m['jenis'] ?? '') === 'qris')
                    QRIS <img src="{{ asset('storage/' . $m['gambar_qris']) }}" alt="QRIS" style="height:48px;display:inline-block;vertical-align:middle">
                @else
                    {{ $m['nomor_rekening'] ?? '' }}
                @endif
            </div>
        @empty
            <p>Belum ada metode pembayaran. Tambahkan minimal satu.</p>
        @endforelse
    </div>

    <div class="pay-actions">
        <form method="POST" action="{{ route('jastip.store') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Posting Jastip</button>
        </form>
    </div>
</main>
@endsection