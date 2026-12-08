@extends('layouts.app')
@section('title', 'Pengaturan')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<div class="pb-5">
<img class="mx-auto w-32 rounded-full" src="{{ asset('images/avatar-fasha.png') }}" alt="">
<h2 class="text-2xl font-bold">{{ optional(auth()->user())->name ?? 'M. Fasha Asshofa' }}</h2>
<small>⭐ 4.5</small></div></header>
<a class="nr-panel nr-row" href="{{ route('dashboard.jastip') }}">
<strong>Dashboard Jastip</strong></>
<a class="nr-panel nr-row" href="{{ url('dashboard-jastip/template-setting') }}">
<strong>Template jastip</strong></a>
<a class="nr-panel nr-row" href="{{ url('ui/akun') }}">
<strong>Akun</strong></a>
<a class="nr-panel nr-row" href="{{ url('ui/disimpan') }}">
<strong>Disimpan</strong></a>
@endsection
@section('bottom')
@include('components.bottom-nav', ['active' => 'user'])
@endsection

