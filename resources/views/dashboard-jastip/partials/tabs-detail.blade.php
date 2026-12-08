{{-- Tab bawah detail jastip: Calon Pembeli | Pembeli | Detail Jastip --}}
@php
    $jid = isset($jastip) ? $jastip->id : null;
    $tabs = [
        'calon' => ['Calon Pembeli', '92px', $jid ? route('dashboard.calon-pembeli', $jid) : route('dashboard-jastip.detail-jastip-calon-pembeli')],
        'pembeli' => ['Pembeli', '66px', $jid ? route('dashboard.pembeli', $jid) : route('dashboard-jastip.detail-jastip-pembeli')],
        'detail' => ['Detail Jastip', '67px', $jid ? route('dashboard.detail', $jid) : route('dashboard-jastip.detail-jastip')],
    ];
@endphp
<nav class="bottom-tabs">
@foreach ($tabs as $key => [$label, $garis, $url])
<a href="{{ $url }}" class="bottom-tabs__item {{ $active === $key ? 'is-active' : '' }}" style="--tab-underline: {{ $garis }}">{{ $label }}</a>
@endforeach
</nav>