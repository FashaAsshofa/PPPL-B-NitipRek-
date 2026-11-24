{{-- Rincian pesanan (nama | jumlah | harga) + total. Dipakai kedua popup detail pesanan. --}}
@foreach ([['Roti Bakar', 3, 'Rp. 15.000'], ['Sate Ayam', 2, 'Rp. 40.000'], ['Mie Goreng', 1, 'Rp. 25.000']] as [$item, $qty, $harga])
    <div class="order-line"><span>{{ $item }}</span><span>{{ $qty }}</span><span>{{ $harga }}</span></div>
@endforeach
<div class="order-total"><span class="order-total__rp">Rp</span><span>Rp. 80.000</span></div>
