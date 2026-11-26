{{-- Tab bawah status jastip: Tersedia | Dalam Proses | Selesai | Gagal | Refund --}}
@php
    $tabs = ['tersedia' => 'Tersedia', 'proses' => 'Dalam Proses', 'selesai' => 'Selesai', 'gagal' => 'Gagal', 'refund' => 'Refund'];
@endphp
<nav class="bottom-tabs" style="--tab-underline: 49px">
    @foreach ($tabs as $key => $label)
        <a href="?status={{ $key }}" class="bottom-tabs__item {{ $active === $key ? 'is-active' : '' }}">{{ $label }}</a>
    @endforeach
</nav>
