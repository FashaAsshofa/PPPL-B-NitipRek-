{{-- Figma: 1.2 Pesen Jastip — PopUp pilih foto bukti pembayaran (212:3066) --}}
@extends('layouts.app')

@section('title', 'Pilih Bukti Pembayaran')
@section('hide_status_bar', true)

@push('page-css')
@vite(['resources/css/pages/popup.css'])
@endpush

@section('content')
<div class="overlay">
    <form class="sheet !pt-4" method="POST" action="{{ route('pembayaran.store', $pesanan->id) }}" enctype="multipart/form-data">
        @csrf

        @if (session('error') || $errors->any())
            <div style="color:#c0392b;font-size:13px;margin-bottom:8px">
                {{ session('error') ?? $errors->first() }}
            </div>
        @endif

        <h2 style="font-weight:700;margin-bottom:8px">Upload bukti pembayaran</h2>
        <p style="font-size:14px;margin-bottom:12px">
            Total: Rp. {{ number_format($pesanan->total_bayar, 0, ',', '.') }}
        </p>

        <input type="file" name="bukti_bayar" accept="image/png,image/jpeg" required style="margin-bottom:16px">

        <button type="submit" class="btn btn-primary btn-lg">Kirim bukti pembayaran</button>
    </form>
</div>
@endsection