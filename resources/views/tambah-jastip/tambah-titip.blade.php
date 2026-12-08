{{-- Buat jastip: halaman 1 --}}
@extends('layouts.app')

@section('title', 'Buat Titipan')

@section('content')
@include('components.app-bar', ['title' => 'Buat Titipan', 'small' => true])
@include('components.form-jastip')
@endsection