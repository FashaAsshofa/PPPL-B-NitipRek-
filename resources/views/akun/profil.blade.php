@extends('layouts.app')
@section('title', 'Akun')
@section('content')
@include('components.app-bar', ['title' => 'Akun'])<main class="nr-account">
<img src="{{ asset('images/avatar-fasha.png') }}" alt="" width="140" class="mx-auto rounded-full">
<h1 class="text-center mt-2" id="profile-name">M. Fasha Asshofa</h1>
<form onsubmit="event.preventDefault(); const editing=this.username.readOnly; this.username.readOnly=this.address.readOnly=!editing; this.querySelector('button').textContent=editing?'Simpan':'Edit akun'; if(editing)this.username.focus(); else document.querySelector('#profile-name').textContent=this.username.value;">
<button class="nr-accent block mx-auto my-5 text-xs">Edit akun</button>
<label for="username">Username</label>
<input id="username" name="username" value="M. Fasha Asshofa" readonly required>
<label for="address">Alamat</label>
<input id="address" name="address" value="Jl. Tegal Mulyorejo Baru 99" readonly required></form>
<p class="nr-accent my-5">Ubah Password</p>
<div class="btn bg-white text-red-500">Hapus Akun</div></main>
@endsection
