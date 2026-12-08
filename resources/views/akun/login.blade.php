@extends('layouts.app')
@section('title', 'Login')
@section('hide_status_bar', true)
@section('content')
<main class="nr-auth">
<div class="brand">
<img src="{{ asset('images/brand-auth.png') }}" alt="NitipRek!"></div>
<form action="{{ route('login.store') }}" method="post">
@csrf
<label for="username">Username</label>
<input id="username" name="username" value="{{ old('username') }}" autocomplete="username" placeholder="Masukin username / akun kamu" required>
@error('username') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror
<label for="password">Password</label>
<input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukin Password kamu" required>
@error('password') <p class="text-red-600" role="alert">{{ $message }}</p> @enderror
<p style="text-align:right" class="nr-accent">Lupa Password ?</p>
<button class="btn btn-primary"> Login</button></form>
<p>Belum punya akun? <a class="nr-accent" href="{{ route('register') }}">Daftar.</a></p>
<p style="color:#aaa">atau</p>
<div class="social">
<img src="{{ asset('images/google-auth.png') }}" alt="">Masuk dengan Google</div>
<div class="social">
<img src="{{ asset('images/facebook-auth.png') }}" alt="">Masuk dengan Facebook</div></main>
@endsection
