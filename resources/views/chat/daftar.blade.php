@extends('layouts.app')
@section('title', 'Chat')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<h1 class="flex items-center justify-center gap-2">
@include('components.icon', ['name' => 'messages', 'class' => 'size-8']) Chat</h1></header>
<main class="px-4 pt-3 pb-20">
<div class="flex items-center gap-3 bg-white rounded-xl px-4 py-2 mb-2">
<img width="44" src="{{ asset('images/avatar-kontak-0.png') }}" alt="">
<div><b>Annie Ting</b>
<p class="text-xs text-gray-400">Baik Kak Terimakasih</p></div>
<small class="ml-auto text-gray-400">09.54</small></div>
<a href="{{ url('/ui/chat/percakapan') }}" class="flex items-center gap-3 bg-white rounded-xl px-4 py-2 mb-2">
<img width="44" src="{{ asset('images/avatar-kontak-1.png') }}" alt="">
<div><b>Slamet Pamungkas</b>
<p class="text-xs text-gray-400">Baik mas</p></div>
<small class="ml-auto text-gray-400">10.24</small></a>
<div class="flex items-center gap-3 bg-white rounded-xl px-4 py-2 mb-2">
<img width="44" src="{{ asset('images/avatar-kontak-2.png') }}" alt="">
<div><b>Kevin Stan</b>
<p class="text-xs text-gray-400">Pesanan saya taruh di depan</p></div>
<small class="ml-auto text-gray-400">11.24</small></div>
<div class="flex items-center gap-3 bg-white rounded-xl px-4 py-2 mb-2">
<img width="44" src="{{ asset('images/avatar-kontak-3.png') }}" alt="">
<div><b>Fajar Ramadhan</b>
<p class="text-xs text-gray-400">Oke</p></div>
<small class="ml-auto text-gray-400">07.24</small></div></main>
@endsection
@section('bottom')
@include('components.bottom-nav', ['active' => 'messages'])
@endsection
