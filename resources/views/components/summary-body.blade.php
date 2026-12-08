{{--
    Isi kartu ringkasan jastip: menu, ongkir, batas waktu, lokasi.
    Dipakai Detail Jastip (dashboard) & Template Setting detail.
--}}
@php
    $menuItems = $menuItems ?? collect([['Nasi Goreng Spesial', 'Rp. 15.000'], ['Ayam Goreng Bakar', 'Rp. 15.000'], ['Es Jeruk Nawar', 'Rp. 5.000'], ['Es Teh Nawar', 'Rp. 5.000']]);
    $ongkir = $ongkir ?? 'Rp. 2.000';
    $batasWaktu = $batasWaktu ?? '19.00';
    $lokasiList = $lokasiList ?? collect(['Warung Nikmat Sejahtera 98', 'Es Buah Pak Roni', 'Risol Mantab Bu Endang']);
@endphp
<div class="summary-card__rows">
    @foreach ($menuItems as $menu)
        @php
            $nama = is_array($menu) ? ($menu[0] ?? '-') : ($menu->nama_item ?? '-');
            $harga = is_array($menu) ? ($menu[1] ?? '-') : 'Rp. ' . number_format((float) ($menu->harga ?? 0), 0, ',', '.');
        @endphp
        <div class="menu-row"><span>{{ $nama }}</span><span>{{ $harga }}</span></div>
    @endforeach
    <div class="divider-inset"></div>
    <div class="menu-row"><span>Harga Ongkir</span><span>{{ $ongkir }}</span></div>
    <div class="divider-inset"></div>
    <div class="menu-row">
        <span>Jastip dibuka sampai</span>
        <span class="flex items-center gap-[6px] pr-[6px]">@include('components.icon', ['name' => 'clock', 'class' => 'size-[15px]']){{ $batasWaktu }}</span>
    </div>
    <div class="divider-inset"></div>
    @foreach ($lokasiList as $lokasi)
        @php $namaLokasi = is_array($lokasi) ? ($lokasi[0] ?? $lokasi) : ($lokasi->nama_lokasi ?? $lokasi); @endphp
        <div class="loc-row">
            @include('components.icon', ['name' => 'pin', 'class' => 'size-5 text-brand'])
            <span>{{ $namaLokasi }}</span>
        </div>
    @endforeach
</div>
