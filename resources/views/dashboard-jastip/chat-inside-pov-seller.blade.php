{{-- Figma: 6.1.2 Chat Inside — POV Seller (187:2398) --}}
@extends('layouts.app')

@section('title', 'Chat — '.$pembeli->name)
@section('screen_class', 'chat-page')
@section('statis', true)

@push('page-css')
    @vite(['resources/css/pages/chat.css'])
@endpush

@section('content')
    <header class="chat-header">
        <a href="javascript:history.back()" class="app-bar__back" aria-label="Kembali">
            @include('components.icon', ['name' => 'back', 'class' => 'size-8'])
        </a>
        @include('components.icon', ['name' => 'user', 'class' => 'size-8'])
        <h1 class="chat-header__name ml-1">{{ $pembeli->name }}</h1>
        <div class="chat-header__actions">
            @include('components.icon', ['name' => 'phone', 'class' => 'size-[18px]'])
            @include('components.icon', ['name' => 'video', 'class' => 'size-[20px]'])
        </div>
    </header>

    <main class="chat-body">
        <p class="text-center text-[12px] text-mute">Belum ada pesan.</p>
    </main>

    <form class="chat-input" onsubmit="return false">
        <input type="text" class="chat-input__field" aria-label="Tulis pesan">
        <div class="chat-input__tools">
            @include('components.icon', ['name' => 'image', 'class' => 'size-[30px]'])
            @include('components.icon', ['name' => 'camera', 'class' => 'size-[31px]'])
        </div>
    </form>
@endsection
