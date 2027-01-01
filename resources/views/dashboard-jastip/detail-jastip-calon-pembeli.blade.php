{{-- Figma: 6.1 Detail Jastip — Calon Pembeli (226:7598) --}}
{{-- 1.1.1.1.1.1.1.1: Load view detail_jastip_calon_pembeli --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Calon Pembeli')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip', 'back' => route('dashboard.jastip')])
    @include('components.pesan')

    <main class="flex flex-col gap-[6px] px-4">
        @forelse ($daftarPesanan as $pesanan)
            <div class="buyer-row">
                <span class="buyer-row__name">{{ $pesanan->user->name }}</span>
                <div class="buyer-row__actions">
                    {{-- UC-16: 2 Klik Verifikasi (tab Calon Pembeli), 2.1 Panggil method verifikasi(id_pembayaran) --}}
                    @if ($pesanan->pembayaran->contains('status_verifikasi', 'menunggu'))
                        <a href="{{ route('pembayaran.buka', $pesanan->id) }}" class="btn btn-outline">Bukti Pembayaran</a>
                        <form method="post" action="{{ route('pembayaran.verifikasi', $pesanan->pembayaran->sortByDesc('id')->first()->id) }}">
                            @csrf
                            <button class="btn btn-primary">Verifikasi</button>
                        </form>
                    @else
                        <span class="pr-2 text-[11px] text-mute">Belum bayar</span>
                    @endif
                </div>
            </div>
        @empty
            <p class="p-4 text-center text-[13px] text-mute">Belum ada calon pembeli.</p>
        @endforelse

        @if ($jastip->masihBuka())
            <form method="post" action="{{ route('jastip.tutup', $jastip->id) }}">
                @csrf
                <button class="close-jastip w-full">Tutup Jastip</button>
            </form>
        @endif
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'calon'])
@endsection
