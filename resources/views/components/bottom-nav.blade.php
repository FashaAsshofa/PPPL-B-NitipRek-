{{-- Navigasi bawah beranda: Beranda | Pesan | Keranjang | Notifikasi | Profil --}}
@php
    $destinations = [
        'home' => auth()->check() ? route('timeline.index') : route('timeline'),
        'messages' => url('/ui/chat'),
        'cart' => auth()->check() ? route('pesanan.index') : url('/ui/pesanan'),
        'bell' => url('/ui/notifikasi'),
        'user' => url('/ui/pengaturan'),
    ];
@endphp
<nav class="bottom-nav">
    @foreach (['home' => 'Beranda', 'messages' => 'Pesan', 'cart' => 'Keranjang', 'bell' => 'Notifikasi', 'user' => 'Profil'] as $icon => $label)
        <a href="{{ $destinations[$icon] }}" class="bottom-nav__item {{ $icon === ($active ?? 'home') ? 'is-active' : '' }}" aria-label="{{ $label }}">
            @include('components.icon', ['name' => $icon, 'class' => 'size-[34px]'])
        </a>
    @endforeach
</nav>
