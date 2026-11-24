{{--
    Isi kartu ringkasan jastip: menu, ongkir, batas waktu, lokasi.
    Dipakai Detail Jastip (dashboard) & Template Setting detail.
--}}
<div class="summary-card__rows">
    @foreach ([['Nasi Goreng Spesial', 'Rp. 15.000'], ['Ayam Goreng Bakar', 'Rp. 15.000'], ['Es Jeruk Nawar', 'Rp. 5.000'], ['Es Teh Nawar', 'Rp. 5.000']] as [$nama, $harga])
        <div class="menu-row"><span>{{ $nama }}</span><span>{{ $harga }}</span></div>
    @endforeach
    <div class="divider-inset"></div>
    <div class="menu-row"><span>Harga Ongkir</span><span>Rp. 2.000</span></div>
    <div class="divider-inset"></div>
    <div class="menu-row">
        <span>Jastip dibuka sampai</span>
        <span class="flex items-center gap-[6px] pr-[6px]">@include('components.icon', ['name' => 'clock', 'class' => 'size-[15px]'])19.00</span>
    </div>
    <div class="divider-inset"></div>
    @foreach (['Warung Nikmat Sejahtera 98', 'Es Buah Pak Roni', 'Risol Mantab Bu Endang'] as $lokasi)
        <div class="loc-row">
            @include('components.icon', ['name' => 'pin', 'class' => 'size-5 text-brand'])
            <span>{{ $lokasi }}</span>
        </div>
    @endforeach
</div>
