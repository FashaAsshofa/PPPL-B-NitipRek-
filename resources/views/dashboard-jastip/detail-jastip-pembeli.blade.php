{{-- Figma: Detail Jastip — Pembeli (terverifikasi) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Pembeli')

@push('page-css')
@vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Dashboard Jastip'])

<main class="flex flex-col gap-[6px] px-4">
    @if (session('ok'))
        <div style="color:#2e7d32;font-size:14px;margin-bottom:6px">{{ session('ok') }}</div>
    @endif
    @if (session('error'))
        <div style="color:#c0392b;font-size:14px;margin-bottom:6px">{{ session('error') }}</div>
    @endif

    @forelse ($daftarPembeli as $pesanan)
        <div class="buyer-row">
            <span class="buyer-row__name">
                {{ $pesanan->user->name }}
                <small style="display:block;opacity:.7">
                    {{ $pesanan->itemPesanan->map(fn ($ip) => $ip->jumlah . 'x ' . $ip->itemJastip->nama_item)->join(', ') }}
                    · {{ ucfirst($pesanan->status) }}
                </small>
            </span>
            <div class="buyer-row__actions">
                <a href="{{ route('dashboard.alamat', $pesanan->id) }}" class="btn btn-outline">Lihat Alamat</a>
                @if ($pesanan->status === 'diproses')
                    <form method="POST" action="{{ route('dashboard.selesai', $pesanan->id) }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-primary">Tandai Selesai</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p style="text-align:center;padding:1.5rem">Belum ada pembeli yang pembayarannya terverifikasi.</p>
    @endforelse
</main>
@endsection

@section('bottom')
@include('dashboard-jastip.partials.tabs-detail', ['active' => 'pembeli'])
@endsection