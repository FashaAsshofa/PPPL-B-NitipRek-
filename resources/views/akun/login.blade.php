@extends('layouts.app')
@section('title', 'Login')
@section('hide_status_bar', true)
@section('content')
<main class="nr-auth">
<div class="brand">
<img src="{{ asset('images/brand-auth.png') }}" alt="NitipRek!"></div>
<form onsubmit="event.preventDefault(); this.querySelector('output').textContent='Pratinjau formulir.';">
<label for="username">Username</label>
<input id="username" autocomplete="username" placeholder="Masukin username / akun kamu" required>
<label for="password">Password</label>
<input id="password" type="password" autocomplete="current-password" placeholder="Masukin Password kamu" required>
<p style="text-align:right" class="nr-accent">Lupa Password ?</p>
<button class="btn btn-primary"> Login</button>
<output aria-live="polite"></output></form>
<p>Belum punya akun? <a class="nr-accent" href="{{ url('/ui/daftar') }}">Daftar.</a></p>
<p style="color:#aaa">atau</p>
<div class="social">
<img src="{{ asset('images/google-auth.png') }}" alt="">Masuk dengan Google</div>
<div class="social">
<img src="{{ asset('images/facebook-auth.png') }}" alt="">Masuk dengan Facebook</div></main>
@endsection
