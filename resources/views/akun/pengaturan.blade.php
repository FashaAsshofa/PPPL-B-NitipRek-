@extends('layouts.app')
@section('title', 'Pengaturan')
@section('hide_status_bar', true)
@section('content')
<header class="nr-hero">
@include('components.status-bar')<div class="pb-5">
@include('components.icon', ['name' => 'user', 'class' => 'mx-auto size-24'])
<h2 class="text-2xl font-bold">{{ auth()->user()->name }}</h2>
@if ($rating = auth()->user()->reviewDiterima()->avg('rating'))<small>⭐ {{ number_format($rating, 1) }}</small>@endif</div></header>
<a class="nr-panel nr-row" href="{{ route('dashboard.jastip') }}">
<strong>Dashboard Jastip</strong> ›</a>
<a class="nr-panel nr-row" href="{{ route('template.index') }}">
<strong>Template jastip</strong> ›</a>
<a class="nr-panel nr-row" href="{{ route('profil.edit') }}">
<strong>Akun</strong> ›</a>
<a class="nr-panel nr-row" href="{{ url('ui/disimpan') }}">
<strong>Disimpan</strong> ›</a>
@endsection
@section('bottom')
@include('components.bottom-nav', ['active' => 'user'])
@endsection
