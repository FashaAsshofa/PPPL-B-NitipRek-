{{-- Figma: 6.1.2 Chat Inside — POV Seller (187:2398) --}}
@extends('layouts.app')

@section('title', 'Chat — Slamet Pamungkas')
@section('screen_class', 'chat-page')

@push('page-css')
    @vite(['resources/css/pages/chat.css'])
@endpush

@section('content')
    <header class="chat-header">
        <a href="javascript:history.back()" class="app-bar__back" aria-label="Kembali">
            @include('components.icon', ['name' => 'back', 'class' => 'size-8'])
        </a>
        <img src="{{ asset('images/avatar-slamet.png') }}" alt="" class="avatar !size-8">
        <h1 class="chat-header__name ml-1">Slamet Pamungkas</h1>
        <div class="chat-header__actions">
            @include('components.icon', ['name' => 'phone', 'class' => 'size-[18px]'])
            @include('components.icon', ['name' => 'video', 'class' => 'size-[20px]'])
        </div>
    </header>

    <main class="chat-body">
        @foreach (['Halo','Siang mas','Saya sudah sampai'] as $pesan)
            <div class="bubble bubble--in">{{ $pesan }} <small>19.45</small></div>
        @endforeach
        <div class="bubble bubble--out">Taruh lobby saja mas <small>19.45 ✓✓</small></div>
        <div class="bubble bubble--in">Baik mas</div>
        <div class="bubble bubble--in bubble--image">
<img src="{{ asset('images/foto-pesanan-chat.png') }}" alt="Pesanan sudah sampai">
<small>19.45</small></div>
        <div class="bubble bubble--out">Siap makasih mas <small>19.45 ✓✓</small></div>
    </main>
    <form class="chat-input" onsubmit="return false">
        <input type="text" class="chat-input__field" aria-label="Tulis pesan">
        <div class="chat-input__tools">
            @include('components.icon', ['name' => 'image', 'class' => 'size-[30px]'])
            @include('components.icon', ['name' => 'camera', 'class' => 'size-[31px]'])
        </div>
    </form>
@endsection
