{{-- 1: Buka halaman profil --}}
@extends('layouts.app')
@section('title', 'Pengaturan')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<div class="pb-5">
<img class="mx-auto w-32 rounded-full" src="{{ asset('images/avatar-fasha.png') }}" alt="Foto profil">
<h2 class="text-2xl font-bold">{{ auth()->user()->name }}</h2>
@if ($rating = auth()->user()->reviewDiterima()->avg('rating'))
<span class="mt-2 inline-flex items-center gap-1 rounded-full bg-white px-3 py-1">
    <svg class="size-5 text-brand" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2.5l2.94 5.96 6.58.96-4.76 4.64 1.12 6.55L12 17.52l-5.88 3.09 1.12-6.55L2.48 9.42l6.58-.96L12 2.5z"/>
    </svg>
    <span class="text-base font-bold text-gray-800">{{ number_format($rating, 1, ',', '.') }}</span>
</span>
@endif
</div></header>
{{-- 2: Klik tombol "Dashboard Jastip" --}}
<a class="nr-panel nr-row border border-brand" href="{{ route('dashboard.jastip') }}">
<img class="size-16 rounded-full bg-gray-100 object-contain" src="{{ asset('images/pengaturan-maskot.png') }}" alt="">
<div class="flex-1"><strong>Dashboard Jastip</strong>
<p class="text-sm">Temukan semua informasi terkait jastip kamu di sini!</p></div>
@include('components.icon', ['name' => 'chevron-right', 'class' => 'size-5 text-gray-300'])</a>
<a class="nr-panel nr-row" href="{{ route('template.index') }}">
<img class="size-6 shrink-0 object-contain" src="{{ asset('images/pengaturan-template.png') }}" alt="">
<strong class="flex-1">Template jastip</strong>
@include('components.icon', ['name' => 'chevron-right', 'class' => 'size-5 text-gray-300'])</a>
<a class="nr-panel nr-row" href="{{ route('profil.edit') }}">
<img class="size-6 shrink-0 object-contain" src="{{ asset('images/pengaturan-akun.png') }}" alt="">
<strong class="flex-1">Akun</strong>
@include('components.icon', ['name' => 'chevron-right', 'class' => 'size-5 text-gray-300'])</a>
<a class="nr-panel nr-row" href="{{ url('ui/disimpan') }}">
<img class="size-6 shrink-0 object-contain" src="{{ asset('images/pengaturan-simpan.png') }}" alt="">
<strong class="flex-1">Disimpan</strong>
@include('components.icon', ['name' => 'chevron-right', 'class' => 'size-5 text-gray-300'])</a>
@endsection
@section('bottom')
@include('components.bottom-nav', ['active' => 'user'])
@endsection