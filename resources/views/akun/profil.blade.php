@extends('layouts.app')
@section('title', 'Akun')
@section('statis', true)
@section('content')
@include('components.app-bar', ['title' => 'Akun'])
<main class="nr-account">
    @include('components.icon', ['name' => 'user', 'class' => 'mx-auto size-24'])
    <h1 class="text-center mt-2">{{ $user->name }}</h1>

    @if (session('status'))
        <p class="mt-4" role="status">{{ session('status') }}</p>
    @endif

    <form action="{{ route('profil.update') }}" method="post">
        @csrf
        @method('PUT')

        <label for="name">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="255" required>
        @error('name') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror

        <label for="username">Username</label>
        <input id="username" name="username" value="{{ old('username', $user->username) }}" autocomplete="username" maxlength="255" required>
        @error('username') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>
        @error('email') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror

        <label for="password">Password baru (opsional)</label>
        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8">
        @error('password') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror

        <button type="submit" class="btn btn-primary mt-5">Simpan perubahan</button>
    </form>
</main>
@endsection
