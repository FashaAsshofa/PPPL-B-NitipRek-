@extends('layouts.app')
@section('title', 'Daftar')
@section('hide_status_bar', true)
@section('content')
<main class="nr-auth">
<div class="brand">
<img src="{{ asset('images/brand-auth.png') }}" alt="NitipRek!"></div>
<form action="{{ route('register.store') }}" method="post">
@csrf
<div class="nr-field">
<label for="username">Username</label>
<input id="username" name="username" value="{{ old('username') }}" autocomplete="username" placeholder="Masukin username / akun kamu" maxlength="255" required>
@error('username') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror
</div>
<div class="nr-field">
<label for="email">Email</label>
<input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="Masukkan email kamu" maxlength="255" required>
@error('email') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror
</div>
<div class="nr-field">
<label for="password">Password</label>
<input id="password" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" minlength="8" required>
@error('password') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror
</div>
<button class="btn btn-primary">Daftar</button></form>
<p>Sudah punya akun? <a class="nr-accent" href="{{ route('login') }}">Masuk.</a></p>
<p style="color:#aaa">atau</p>
<div class="social">
<img src="{{ asset('images/google-auth.png') }}" alt="">Masuk dengan Google</div>
<div class="social">
<img src="{{ asset('images/facebook-auth.png') }}" alt="">Masuk dengan Facebook</div></main>
@endsection
