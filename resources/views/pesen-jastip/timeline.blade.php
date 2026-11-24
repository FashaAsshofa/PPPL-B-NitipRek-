{{-- Figma: 1. Timeline (235:5171) --}}
@extends('layouts.app')

@section('title', 'Timeline')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/timeline.css'])
@endpush

@section('content')
    @include('components.home-header')

    @php
        $deskripsi = 'Ayam bakar yang kami sajikan memiliki cita rasa yang luar biasa. Dimasak dengan bumbu rempah pilihan dan dibakar hingga sempurna, ayam ini menawarkan kombinasi rasa yang menggugah selera. Setiap gigitan memberikan kelezatan yang tak terlupakan, menjadikannya pilihan ideal untuk santapan bersama keluarga atau teman.';
        $posts = [
            ['title' => 'Ayam Bakar Bu Karti', 'desc' => $deskripsi, 'photo' => 'ayam-bakar.png', 'badge' => ['1 jam lagi', 'warn']],
            ['title' => 'Ayam Bakar Bu Nyam', 'desc' => 'Ayam Enak', 'class' => 'post-card--tall',
             'items' => [['Ayam Goreng', 'Rp. 15.000'], ['Bebek Goreng', 'Rp. 18.000'], ['Telur Goreng', 'Rp. 10.000']],
             'badge' => ['6 jam lagi', 'ok']],
            ['title' => 'Ayam Goreng Pak Bon', 'desc' => str_replace('Ayam bakar', 'Ayam goreng', $deskripsi), 'photo' => 'ayam-goreng.png', 'badge' => ['15 menit lagi', 'danger']],
        ];
    @endphp

    <main class="timeline-feed">
        @foreach ($posts as $post)
            @include('components.post-card', $post)
        @endforeach
    </main>

    <a href="{{ route('tambah-titip') }}" class="fab" aria-label="Buat jastip">
        @include('components.icon', ['name' => 'plus', 'class' => 'size-7'])
    </a>
@endsection

@section('bottom')
    @include('components.bottom-nav', ['active' => 'home'])
@endsection
