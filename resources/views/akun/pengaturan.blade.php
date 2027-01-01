{{-- 1: Buka halaman profil --}}
@extends('layouts.app')
@section('title', 'Pengaturan')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<div class="pb-5">
<img class="mx-auto size-32 rounded-full object-cover object-top" src="{{ auth()->user()->avatarUrl() ?? asset('images/avatar-fasha.png') }}" alt="Foto profil">
<h2 class="mt-2 text-2xl font-bold">{{ auth()->user()->name }}</h2>
@if ($rating = auth()->user()->reviewDiterima()->avg('rating'))
<span class="nr-rating-pill">
    <svg class="size-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2.5l2.94 5.96 6.58.96-4.76 4.64 1.12 6.55L12 17.52l-5.88 3.09 1.12-6.55L2.48 9.42l6.58-.96L12 2.5z"/>
    </svg>
    <span>{{ number_format($rating, 1, ',', '.') }}</span>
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
<button type="button" class="nr-panel nr-row w-[calc(100%-32px)] text-left text-danger" onclick="document.getElementById('logout-dialog').showModal()">
<svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
    <polyline points="16 17 21 12 16 7"/>
    <line x1="21" y1="12" x2="9" y2="12"/>
</svg>
<strong class="flex-1">Keluar</strong>
@include('components.icon', ['name' => 'chevron-right', 'class' => 'size-5 text-gray-300'])</button>

<dialog id="logout-dialog" class="nr-confirm" aria-label="Konfirmasi keluar">
    <h2 class="text-[16px] font-bold text-ink">Keluar dari Akun?</h2>
    <p class="mt-2 text-[13px] leading-snug text-mute">Kamu perlu masuk lagi untuk mengakses akun dan pesananmu.</p>
    <form action="{{ route('logout') }}" method="post" class="mt-5 flex gap-2">
        @csrf
        <button type="button" class="btn btn-soft" onclick="this.closest('dialog').close()">Batal</button>
        <button type="submit" class="btn btn-primary">Ya, Keluar</button>
    </form>
</dialog>
@endsection
@section('bottom')
@include('components.bottom-nav', ['active' => 'user'])
@endsection