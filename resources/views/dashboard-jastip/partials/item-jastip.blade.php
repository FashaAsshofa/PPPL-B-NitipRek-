{{-- Satu baris calon pembeli: nama + [Bukti Pembayaran] [Verifikasi]. Figma: Item Jastip (225:7250) --}}
@php
    $adaPesanan = isset($pesanan);
    if ($adaPesanan) {
        $bayar = $pesanan->pembayaran;
        if ($bayar instanceof \Illuminate\Database\Eloquent\Collection) {
            $bayar = $bayar->last();
        }
    }
@endphp

<div class="buyer-row">
    <span class="buyer-row__name">{{ $adaPesanan ? $pesanan->user->name : $nama }}</span>
    <div class="buyer-row__actions">
        @if ($adaPesanan)
            @if (! $bayar)
                <span class="btn btn-outline" style="opacity:.6;pointer-events:none">Belum bayar</span>
            @else
                <a href="{{ route('pembayaran.buka', $pesanan->id) }}" class="btn btn-outline">Bukti Pembayaran</a>
                @if ($bayar->status_verifikasi === 'terverifikasi')
                    <span class="btn btn-primary" style="opacity:.6;pointer-events:none">Terverifikasi</span>
                @else
                    <form method="POST" action="{{ route('pembayaran.verifikasi', $pesanan->id) }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-primary">Verifikasi</button>
                    </form>
                @endif
            @endif
        @else
            <a href="{{ route('dashboard-jastip.popup-pembayaran-detail-pesanan') }}" class="btn btn-outline">Bukti Pembayaran</a>
            <a href="{{ route('dashboard-jastip.detail-jastip-pembeli') }}" class="btn btn-primary">Verifikasi</a>
        @endif
    </div>
</div>