{{-- Figma: Item Jastip (225:7250) — komponen baris calon pembeli --}}
@extends('layouts.app')

@section('title', 'Item Jastip')
@section('hide_status_bar', true)
@section('screen_class', '!max-w-[328px] !bg-transparent !min-h-0')

@push('page-css')
    @vite(['resources/css/pages/dashboard.css'])
@endpush

@section('content')
    @include('dashboard-jastip.partials.item-jastip', ['nama' => 'Joko Santoso'])
@endsection
