{{-- Figma: 1.2 Pesen Jastip — PopUp "Titip sekarang" (202:2724) --}}
@extends('layouts.app')

@section('title', 'Titip Sekarang')
@section('hide_status_bar', true)
@section('screen_class', '!bg-transparent')

@push('page-css')
    @vite(['resources/css/pages/popup.css'])
@endpush

@section('content')
    @php
        $menu = [['Nasi Goreng Spesial', 'Rp.15.000'], ['Ayam Goreng Bakar', 'Rp.15.000'], ['Es Jeruk Nawar', 'Rp.5.000'], ['Es Teh Nawar', 'Rp.5.000']];
    @endphp

    <div class="overlay">
        <form class="sheet !pt-4" action="{{ route('pesen-jastip.bayar-jastip') }}" method="get">
            @foreach ($menu as [$nama, $harga])
                <div class="order-item">
                    <span class="order-item__name">{{ $nama }}</span>
                    <span class="order-item__price">{{ $harga }}</span>
                    <div class="order-stepper">
                        <button type="button" aria-label="Kurangi">@include('components.icon', ['name' => 'minus', 'class' => 'size-[14px]'])</button>
                        <span class="w-[9px] text-center font-medium">0</span>
                        <button type="button" aria-label="Tambah">@include('components.icon', ['name' => 'plus', 'class' => 'size-[14px]'])</button>
                    </div>
                </div>
            @endforeach

            <label class="order-note"><input type="text" placeholder="Ada Catatan?..." class="w-full bg-transparent placeholder:text-mute"></label>

            <div class="order-address">
                @include('components.icon', ['name' => 'pin', 'class' => 'size-4 text-brand'])
                <span>Jl. Tegal Mulyorejo Baru 99</span>
            </div>

            <div class="order-ongkir"><span>Harga Ongkir</span><span>Rp.2.000</span></div>

            <button type="submit" class="btn btn-primary btn-lg">Titip sekarang</button>
        </form>
    </div>
@endsection
