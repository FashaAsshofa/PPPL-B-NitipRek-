{{-- Figma: 6.1.2 Chat Inside — POV Seller (187:2398) --}}
@extends('layouts.app')

@section('title', 'Chat — Kevin Stan')
@section('screen_class', 'chat-page')

@push('page-css')
    @vite(['resources/css/pages/chat.css'])
@endpush

@section('content')
    <header class="chat-header">
        <a href="javascript:history.back()" class="app-bar__back" aria-label="Kembali">
            @include('components.icon', ['name' => 'back', 'class' => 'size-8'])
        </a>
        <img src="{{ asset('images/avatar-kevin.png') }}" alt="" class="avatar !size-8">
        <h1 class="chat-header__name ml-1">Kevin Stan</h1>
        <div class="chat-header__actions">
            @include('components.icon', ['name' => 'phone', 'class' => 'size-[18px]'])
            @include('components.icon', ['name' => 'video', 'class' => 'size-[20px]'])
        </div>
    </header>

    <main class="chat-body">
        <div class="bubble bubble--out">mas ayam gorengnya ganti bebek ya
            <span class="bubble__meta">19.45 @include('components.icon', ['name' => 'check-double', 'class' => 'size-[9px]'])</span>
        </div>

        <div class="bubble bubble--out bubble--image">
            <img src="{{ asset('images/bebek-chat.png') }}" alt="Bebek goreng">
            <div class="bubble__meta">19.45 @include('components.icon', ['name' => 'check-double', 'class' => 'size-[9px]'])</div>
        </div>

        <div class="bubble bubble--out">yang ini
            <span class="bubble__meta">19.45 @include('components.icon', ['name' => 'check-double', 'class' => 'size-[9px]'])</span>
        </div>

        <div class="bubble bubble--in">Baik mas <span class="bubble__meta">19.45</span></div>
    </main>

    <form class="chat-input" onsubmit="return false">
        <input type="text" class="chat-input__field" aria-label="Tulis pesan">
        <div class="chat-input__tools">
            @include('components.icon', ['name' => 'image', 'class' => 'size-[30px]'])
            @include('components.icon', ['name' => 'camera', 'class' => 'size-[31px]'])
        </div>
    </form>
@endsection
