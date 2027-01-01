{{-- Header beranda oranye: logo NitipRek! + kolom cari, lalu bar kategori & filter. --}}
@php
    $cariAktif = $cari ?? request('q', '');
    $tagAktif = strtolower((string) ($tag ?? request('tag', '')));
    $statusAktif = (string) ($status ?? request('status', ''));
    $urutAktif = (string) ($urut ?? request('urut', 'terbaru'));
    $daftarTag = [
        'makanan' => 'Makanan',
        'minuman' => 'Minuman',
        'jajanan' => 'Jajanan',
        'camilan' => 'Camilan',
        'minimarket' => 'Minimarket',
        'atk' => 'ATK',
    ];
    $adaFilter = $statusAktif !== '' || $urutAktif !== 'terbaru' || $tagAktif !== '';
    $baseQuery = array_filter([
        'q' => $cariAktif !== '' ? $cariAktif : null,
        'status' => $statusAktif !== '' ? $statusAktif : null,
        'urut' => $urutAktif !== 'terbaru' ? $urutAktif : null,
    ]);
@endphp
<div class="home-header">
    @include('components.status-bar')
    <div class="home-header__row">
        <a href="{{ route('timeline.index') }}" class="home-header__brand">
            <img src="{{ asset('images/logo-nitiprek-mark.png') }}" alt="" class="home-header__logo">
            <span>NitipRek!</span>
        </a>
        <form action="{{ route('timeline.index') }}" method="get" class="home-search">
            @if ($tagAktif !== '') <input type="hidden" name="tag" value="{{ $tagAktif }}"> @endif
            @if ($statusAktif !== '') <input type="hidden" name="status" value="{{ $statusAktif }}"> @endif
            @if ($urutAktif !== 'terbaru') <input type="hidden" name="urut" value="{{ $urutAktif }}"> @endif
            <input type="search" name="q" value="{{ $cariAktif }}" placeholder="Cari Jastip..." aria-label="Cari jastip" class="w-full bg-transparent text-ink placeholder:text-placeholder">
            <button type="submit" aria-label="Cari" class="shrink-0 text-ink">
                @include('components.icon', ['name' => 'search', 'class' => 'size-[18px]'])
            </button>
        </form>
    </div>
</div>
<div class="category-bar">
    <div class="category-bar__list">
        @foreach ($daftarTag as $nilai => $label)
            @php
                $isActive = $tagAktif === $nilai;
                $params = $isActive ? $baseQuery : array_merge($baseQuery, ['tag' => $nilai]);
            @endphp
            <a href="{{ route('timeline.index', $params) }}" class="chip-outline {{ $isActive ? 'is-active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
    <button type="button" class="category-bar__filter relative shrink-0" aria-label="Filter jastip" onclick="document.getElementById('filter-timeline').showModal()">
        @include('components.icon', ['name' => 'filter', 'class' => 'size-[22px]'])
        @if ($adaFilter)
            <span class="absolute -top-0.5 -right-0.5 size-2 rounded-full bg-brand"></span>
        @endif
    </button>
</div>

<dialog id="filter-timeline" class="nr-sheet" aria-label="Filter jastip">
    <form action="{{ route('timeline.index') }}" method="get" class="flex flex-col gap-4">
        @if ($cariAktif !== '') <input type="hidden" name="q" value="{{ $cariAktif }}"> @endif
        <div class="flex items-center justify-between">
            <h2 class="text-[16px] font-bold text-ink">Filter Jastip</h2>
            <button type="button" onclick="this.closest('dialog').close()" class="text-sm font-semibold text-mute">Tutup</button>
        </div>

        <div>
            <p class="mb-2 text-[12px] font-bold text-ink">Kategori</p>
            <div class="flex flex-wrap gap-2">
                <label class="nr-filter-pill">
                    <input type="radio" name="tag" value="" class="sr-only" @checked($tagAktif === '')>
                    <span>Semua</span>
                </label>
                @foreach ($daftarTag as $nilai => $label)
                    <label class="nr-filter-pill">
                        <input type="radio" name="tag" value="{{ $nilai }}" class="sr-only" @checked($tagAktif === $nilai)>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <p class="mb-2 text-[12px] font-bold text-ink">Status</p>
            <div class="flex flex-wrap gap-2">
                @foreach (['' => 'Semua', 'buka' => 'Masih Buka', 'tutup' => 'Sudah Tutup'] as $nilai => $label)
                    <label class="nr-filter-pill">
                        <input type="radio" name="status" value="{{ $nilai }}" class="sr-only" @checked($statusAktif === $nilai)>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <p class="mb-2 text-[12px] font-bold text-ink">Urutkan</p>
            <div class="flex flex-wrap gap-2">
                @foreach (['terbaru' => 'Terbaru', 'deadline' => 'Deadline Terdekat', 'ongkir' => 'Ongkir Termurah'] as $nilai => $label)
                    <label class="nr-filter-pill">
                        <input type="radio" name="urut" value="{{ $nilai }}" class="sr-only" @checked($urutAktif === $nilai)>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="mt-1 flex gap-2">
            <a href="{{ route('timeline.index', $cariAktif !== '' ? ['q' => $cariAktif] : []) }}" class="btn btn-soft">Reset</a>
            <button type="submit" class="btn btn-primary">Terapkan</button>
        </div>
    </form>
</dialog>
