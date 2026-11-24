{{-- Header beranda oranye: logo NitipRek! + kolom cari, lalu bar kategori. --}}
<div class="home-header">
    @include('components.status-bar')
    <div class="home-header__row">
        <div class="home-header__brand">
            <img src="{{ asset('images/logo-nitiprek-mark.png') }}" alt="" class="home-header__logo">
            <span>NitipRek!</span>
        </div>
        <label class="home-search">
            <input type="search" placeholder="Cari Jastip..." class="w-full bg-transparent placeholder:text-placeholder">
            @include('components.icon', ['name' => 'search', 'class' => 'size-[18px]'])
        </label>
    </div>
</div>
<div class="category-bar">
    <div class="category-bar__list">
        @foreach (['Makanan', 'Minuman', 'Jajanan', 'Camilan'] as $i => $kat)
            <a href="#" class="chip-outline {{ $i === 0 ? 'is-active' : '' }}">{{ $kat }}</a>
        @endforeach
    </div>
    @include('components.icon', ['name' => 'filter', 'class' => 'category-bar__filter size-[22px]'])
</div>
