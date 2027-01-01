@extends('layouts.app')
@section('title', 'Akun')
@section('statis', true)
@section('content')
@include('components.app-bar', ['title' => 'Akun'])
<main class="nr-account pb-8">
    @if ($avatarUrl = $user->avatarUrl())
        <img class="mx-auto size-24 rounded-full object-cover object-top" src="{{ $avatarUrl }}" alt="Foto profil {{ $user->name }}">
    @else
        @include('components.icon', ['name' => 'user', 'class' => 'mx-auto size-24'])
    @endif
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

        <button type="button" class="mt-4 block text-sm font-bold text-brand" onclick="document.getElementById('ubah-password-dialog').showModal()">Ubah Password</button>

        <button type="submit" class="btn btn-primary mt-5">Simpan perubahan</button>
    </form>

    <button type="button" class="btn btn-outline-danger mt-3" onclick="document.getElementById('hapus-akun-dialog').showModal()">Hapus Akun</button>

    <dialog id="ubah-password-dialog" class="nr-confirm text-left" aria-label="Ubah password">
        <h2 class="text-center text-[16px] font-bold text-ink">Ubah Password</h2>
        <form action="{{ route('profil.update') }}" method="post" class="mt-4">
            @csrf
            @method('PUT')
            <label for="password" class="!mt-0 text-sm">Password baru</label>
            <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" minlength="8" class="!bg-surface" required>
            @error('password') <p class="mt-1 text-xs text-red-600" role="alert">{{ $message }}</p> @enderror
            <div class="mt-5 flex gap-2">
                <button type="button" class="btn btn-soft" onclick="this.closest('dialog').close()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </dialog>

    <dialog id="hapus-akun-dialog" class="nr-confirm" aria-label="Konfirmasi hapus akun">
        <h2 class="text-[16px] font-bold text-ink">Hapus Akun?</h2>
        <p class="mt-2 text-[13px] leading-snug text-mute">Akun dan seluruh data terkait akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.</p>
        <form action="{{ route('profil.destroy') }}" method="post" class="mt-5 flex gap-2">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-soft" onclick="this.closest('dialog').close()">Batal</button>
            <button type="submit" class="btn bg-danger text-white">Ya, Hapus</button>
        </form>
    </dialog>
</main>
@if ($errors->has('password'))
    <script>document.getElementById('ubah-password-dialog')?.showModal();</script>
@endif
@endsection
