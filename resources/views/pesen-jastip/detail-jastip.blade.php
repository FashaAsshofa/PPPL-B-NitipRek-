{{-- Figma: 1.2 Detail Jastip (200:2345) --}}
@extends('layouts.app')

@section('title', 'Detail Jastip')

@push('page-css')
    @vite(['resources/css/pages/detail-jastip.css'])
@endpush

@section('content')
    @include('components.app-bar', ['title' => 'Detail Jastip'])

    @php
        $menu = [
            ['Nasi Goreng Spesial', 'Rp. 15.000'],
            ['Ayam Goreng Bakar', 'Rp. 15.000'],
            ['Es Jeruk Nawar', 'Rp. 5.000'],
            ['Es Teh Nawar', 'Rp. 5.000'],
        ];
    @endphp

    <main class="post-card detail-jastip">
        <div class="post-head">
            <img src="{{ asset('images/avatar-budi.png') }}" alt="" class="avatar">
            <span class="post-head__name">Budi Mulyadi</span>
            <span class="post-head__rate">
                @include('components.icon', ['name' => 'star', 'class' => 'size-[14px] text-brand'])4,5
            </span>
            <span class="post-head__time">30 Menit Yang lalu</span>
        </div>

        <h2 class="post-title">Ayam Bakar Bu Karti</h2>
        <p class="post-desc">Ayam bakar yang kami sajikan memiliki cita rasa yang luar biasa. Dimasak dengan bumbu rempah pilihan dan dibakar hingga sempurna, ayam ini menawarkan kombinasi rasa yang menggugah selera. Setiap gigitan memberikan kelezatan yang tak terlupakan, menjadikannya pilihan ideal untuk santapan bersama keluarga atau teman.</p>

        <img src="{{ asset('images/ayam-bakar.png') }}" alt="Ayam Bakar Bu Karti" class="post-photo">

        <div class="mt-[18px]">
            @foreach ($menu as [$nama, $harga])
                <div class="menu-row"><span>{{ $nama }}</span><span>{{ $harga }}</span></div>
            @endforeach
            <div class="divider-inset"></div>
            <div class="menu-row"><span>Harga Ongkir</span><span>Rp. 2.000</span></div>
            <div class="divider-inset"></div>
            <div class="loc-row">
                @include('components.icon', ['name' => 'pin', 'class' => 'size-5 text-brand'])
                <span>Warung Nikmat Sejahtera 98</span>
            </div>
        </div>

        <div class="mt-2 flex flex-col gap-2">
            <a href="{{ route('pesen-jastip.popup-titip-sekarang') }}" class="btn btn-primary">Titip Sekarang</a>
            <a href="{{ url('/ui/chat/percakapan') }}" class="btn btn-soft">Hubungi Jastiper</a>
        </div>

        <div class="post-foot">
            @include('components.icon', ['name' => 'chat', 'class' => 'size-6'])
            @include('components.icon', ['name' => 'bookmark', 'class' => 'size-6'])
            @include('components.icon', ['name' => 'share', 'class' => 'size-6'])
            <span class="post-foot__note">Jastip akan ditutup</span>
            <span class="badge badge-ok">6 jam lagi</span>
        </div>
    </main>
@endsection
