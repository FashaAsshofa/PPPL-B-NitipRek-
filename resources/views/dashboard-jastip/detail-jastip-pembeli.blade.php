{{-- Figma: 6.2 Detail Jastip — Pembeli (226:8559) --}}
@extends('layouts.app')

@section('title', 'Dashboard Jastip — Pembeli')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Dashboard Jastip', 'back' => route('dashboard.jastip')])
    @include('components.pesan')

    <main class="flex flex-col gap-[6px] px-4 pb-[70px]">
        @forelse ($daftarPembeli as $pesanan)
            <a href="{{ route('dashboard.alamat', $pesanan->id) }}" class="order-card">
                <div class="order-card__head">
                    <h2 class="order-card__name">{{ $pesanan->user->name }}</h2>
                    <div class="order-card__meta">
                        <span class="order-card__time">{{ $pesanan->tgl_pesan->locale('id')->diffForHumans() }}</span>
                        <span class="badge badge-status {{ $pesanan->status === 'selesai' ? 'badge-ok' : 'badge-dark' }}">{{ $pesanan->status === 'selesai' ? 'Selesai' : 'Belum' }}</span>
                    </div>
                </div>
                <div class="order-card__addr">
                    @include('components.icon', ['name' => 'pin', 'class' => 'size-[17px] text-brand'])
                    <span>{{ $pesanan->alamatPengantaran->detail_alamat }}</span>
                </div>
                <div class="order-card__lines">
                    @foreach ($pesanan->itemPesanan as $baris)
                        <div class="order-card__line"><span>{{ $baris->itemJastip->nama_item }}</span><span>{{ $baris->jumlah }}</span><span>@include('components.rupiah', ['nilai' => $baris->subtotal])</span></div>
                    @endforeach
                </div>
                <div class="order-card__total"><span class="rp">Rp</span><span>@include('components.rupiah', ['nilai' => $pesanan->total_bayar])</span></div>
                <div class="order-card__chevron">@include('components.icon', ['name' => 'chevron-right', 'class' => 'size-[15px]'])</div>
            </a>
            @if ($pesanan->status === 'diproses')
                <form method="post" action="{{ route('pesanan.tandai-diantar', $pesanan->id) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-primary">Mulai antar</button>
                </form>
            @elseif ($pesanan->status === 'diantar')
                <form method="post" action="{{ route('dashboard.selesai', $pesanan->id) }}">
                    @csrf
                    <button class="btn btn-primary">Tandai Selesai</button>
                </form>
            @endif
        @empty
            <p class="p-4 text-center text-[13px] text-mute">Belum ada pembeli terverifikasi.</p>
        @endforelse
    </main>
@endsection

@section('bottom')
    @include('dashboard-jastip.partials.tabs-detail', ['active' => 'pembeli'])
@endsection

@isset($urlHalaman)
    @push('scripts')
        <script>history.replaceState(null, '', @json($urlHalaman));</script>
    @endpush
@endisset
