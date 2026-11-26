{{-- Satu baris calon pembeli: nama + [Bukti Pembayaran] [Verifikasi]. Figma: Item Jastip (225:7250) --}}
<div class="buyer-row">
    <span class="buyer-row__name">{{ $nama }}</span>
    <div class="buyer-row__actions">
        <a href="{{ route('dashboard-jastip.popup-pembayaran-detail-pesanan') }}" class="btn btn-outline">Bukti Pembayaran</a>
        <a href="{{ route('dashboard-jastip.detail-jastip-pembeli') }}" class="btn btn-primary">Verifikasi</a>
    </div>
</div>
