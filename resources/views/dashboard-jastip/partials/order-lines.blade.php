{{-- Rincian pesanan (nama | jumlah | harga) + total. Dipakai kedua popup detail pesanan. --}}
@foreach ($pesanan->itemPesanan as $baris)
    <div class="order-line"><span>{{ $baris->itemJastip->nama_item }}@if ($baris->catatan)<small class="block font-normal text-mute">{{ $baris->catatan }}</small>@endif</span><span>{{ $baris->jumlah }}</span><span>@include('components.rupiah', ['nilai' => $baris->subtotal])</span></div>
@endforeach
<div class="order-total"><span class="order-total__rp">Rp</span><span>@include('components.rupiah', ['nilai' => $pesanan->total_bayar])</span></div>
