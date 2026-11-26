{{-- Figma: 1.3 Tambah Jastip — PopUp pilih template (213:3272) --}}
@extends('layouts.app')

@section('title', 'Pilih Template')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/popup.css'])
@endpush

@section('content')
    <div class="overlay">
        <div class="sheet !px-[21px] !pt-[21px] !pb-[21px]">
            @foreach (['Template Sabeni', 'Penyetan Podjok', 'Keliling Keputih'] as $template)
                <a href="{{ route('tambah-titip-1') }}" class="template-pick">{{ $template }}</a>
            @endforeach
        </div>
    </div>
@endsection
