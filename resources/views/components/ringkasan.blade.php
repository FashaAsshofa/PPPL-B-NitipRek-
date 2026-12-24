{{-- Isi kartu ringkasan: menu, ongkir, batas waktu, lokasi. --}}
<div class="summary-card__rows">
    @foreach ($menu as $item)
        <div class="menu-row"><span>{{ $item->nama_item }}</span><span>@include('components.rupiah', ['nilai' => $item->harga])</span></div>
    @endforeach
    <div class="divider-inset"></div>
    <div class="menu-row"><span>Harga Ongkir</span><span>@include('components.rupiah', ['nilai' => $ongkir])</span></div>
    @if ($batas)
        <div class="divider-inset"></div>
        <div class="menu-row">
            <span>Jastip dibuka sampai</span>
            <span class="flex items-center gap-[6px] pr-[6px]">@include('components.icon', ['name' => 'clock', 'class' => 'size-[15px]']){{ $batas }}</span>
        </div>
    @endif
    <div class="divider-inset"></div>
    @foreach ($lokasi as $nama)
        <div class="loc-row">
            @include('components.icon', ['name' => 'pin', 'class' => 'size-5 text-brand'])
            <span>{{ $nama }}</span>
        </div>
    @endforeach
</div>
