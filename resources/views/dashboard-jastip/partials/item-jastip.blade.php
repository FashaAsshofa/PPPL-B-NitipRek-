{{-- Satu baris calon pembeli: nama + [Bukti Pembayaran] [Verifikasi]. Figma: Item Jastip (225:7250) --}}
@php
    $namaPembeli = $nama ?? optional($pesanan->user ?? null)->name ?? '-';
    $pesananId = $pesanan->id ?? null;
    $buktiRoute = $pesananId ? route('pembayaran.buka', $pesananId) : route('dashboard-jastip.popup-pembayaran-detail-pesanan');
    $verifikasiRoute = $pesananId ? route('pembayaran.buka', $pesananId) : route('dashboard-jastip.detail-jastip-pembeli');
@endphp
<div class="buyer-row">
    <span class="buyer-row__name">{{ $namaPembeli }}</span>
    <div class="buyer-row__actions">
        <a href="{{ $buktiRoute }}" class="btn btn-outline">Bukti Pembayaran</a>
        <a href="{{ $verifikasiRoute }}" class="btn btn-primary">Verifikasi</a>
    </div>
</div>
