<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'NitipRek!')</title>

    {{-- CSS GLOBAL: berlaku untuk semua halaman --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS KHUSUS HALAMAN: di-push dari masing-masing blade (@push('page-css')) --}}
    @stack('page-css')
</head>
<body class="@yield('body_class')" @auth data-versi="{{ (int) \Illuminate\Support\Facades\Cache::get('versi_data', 0) }}" @endauth @hasSection('statis') data-statis @endif>
    <div class="screen @yield('screen_class')">

        {{-- Status bar (9:41, sinyal, baterai) mengikuti desain Figma.
             Halaman popup/notifikasi menyembunyikannya dengan @section('hide_status_bar', true).
             Hapus blok ini kalau dipakai di perangkat sungguhan. --}}
        @sectionMissing('hide_status_bar')
            @include('components.status-bar')
        @endif

        @yield('content')

        {{-- Tambahan UC-10 (Anggi - Melihat Status Pesanan): aktifkan pelacakan GPS di semua halaman jastiper. --}}
        @include('components.gps-jastiper')

        @yield('bottom')
    </div>

    @stack('scripts')
</body>
</html>
