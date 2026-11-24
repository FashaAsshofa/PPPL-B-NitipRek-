{{-- Navigasi bawah beranda: Beranda | Pesan | Keranjang | Notifikasi | Profil --}}
@php
    $destinations = ['home'=>'/pesen-jastip/timeline','messages'=>'/ui/chat','cart'=>'/ui/pesanan','bell'=>'/ui/notifikasi','user'=>'/ui/pengaturan'];
@endphp
<nav class="bottom-nav">
    @foreach (['home' => 'Beranda', 'messages' => 'Pesan', 'cart' => 'Keranjang', 'bell' => 'Notifikasi', 'user' => 'Profil'] as $icon => $label)
        <a href="{{ url($destinations[$icon]) }}" class="bottom-nav__item {{ $icon === ($active ?? 'home') ? 'is-active' : '' }}" aria-label="{{ $label }}">
            @include('components.icon', ['name' => $icon, 'class' => 'size-[34px]'])
        </a>
    @endforeach
</nav>
