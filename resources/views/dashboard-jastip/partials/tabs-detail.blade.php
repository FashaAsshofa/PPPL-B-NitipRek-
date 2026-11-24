{{-- Tab bawah detail jastip: Calon Pembeli | Pembeli | Detail Jastip --}}
@php
    $tabs = [
        'calon'  => ['Calon Pembeli', '92px'],
        'pembeli' => ['Pembeli', '66px'],
        'detail' => ['Detail Jastip', '67px'],
    ];
@endphp
<nav class="bottom-tabs">
    @foreach ($tabs as $key => [$label, $garis])
        <a href="#" class="bottom-tabs__item {{ $active === $key ? 'is-active' : '' }}" style="--tab-underline: {{ $garis }}">{{ $label }}</a>
    @endforeach
</nav>
