{{-- App bar: tombol back + judul. @include('components.app-bar', ['title' => 'Detail Jastip', 'back' => url]) --}}
<header class="app-bar">
    <a href="{{ $back ?? 'javascript:history.back()' }}" class="app-bar__back" aria-label="Kembali">
        @include('components.icon', ['name' => 'back', 'class' => 'size-8'])
    </a>
    <h1 class="app-bar__title {{ ($small ?? false) ? 'app-bar__title--sm' : '' }}">{{ $title }}</h1>
</header>
