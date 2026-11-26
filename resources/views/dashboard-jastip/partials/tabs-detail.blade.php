{{-- Tab bawah detail jastip: Calon Pembeli | Pembeli | Detail Jastip --}}
@php
    $tabs = [
        'calon'  => ['Calon Pembeli', '92px', 'dashboard-jastip.detail-jastip-calon-pembeli'],
        'pembeli' => ['Pembeli', '66px', 'dashboard-jastip.detail-jastip-pembeli'],
        'detail' => ['Detail Jastip', '67px', 'dashboard-jastip.detail-jastip'],
    ];
@endphp
<nav class="bottom-tabs">
    @foreach ($tabs as $key => [$label, $garis, $rute])
        <a href="{{ route($rute) }}" class="bottom-tabs__item {{ $active === $key ? 'is-active' : '' }}" style="--tab-underline: {{ $garis }}">{{ $label }}</a>
    @endforeach
</nav>
