{{-- Tab bawah detail jastip: Calon Pembeli | Pembeli | Detail Jastip --}}
@php
    $jastipId = $jastipId ?? null;
    $tabs = [
        'calon'  => ['Calon Pembeli', '92px', $jastipId ? route('dashboard.calon-pembeli', $jastipId) : route('dashboard-jastip.detail-jastip-calon-pembeli')],
        'pembeli' => ['Pembeli', '66px', $jastipId ? route('dashboard.pembeli', $jastipId) : route('dashboard-jastip.detail-jastip-pembeli')],
        'detail' => ['Detail Jastip', '67px', $jastipId ? route('dashboard.detail', $jastipId) : route('dashboard-jastip.detail-jastip')],
    ];
@endphp
<nav class="bottom-tabs">
    @foreach ($tabs as $key => [$label, $garis, $url])
        <a href="{{ $url }}" class="bottom-tabs__item {{ $active === $key ? 'is-active' : '' }}" style="--tab-underline: {{ $garis }}">{{ $label }}</a>
    @endforeach
</nav>
