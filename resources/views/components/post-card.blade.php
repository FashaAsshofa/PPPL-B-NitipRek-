{{--
    Kartu postingan jastip (timeline).
    @include('components.post-card', [
        'name' => 'Budi Mulyadi', 'avatar' => 'avatar-budi.png', 'title' => '...',
        'desc' => '...', 'photo' => 'ayam-bakar.png',
        'items' => [['Ayam Goreng', 'Rp. 15.000']],  // opsional: daftar "Titipan tersedia"
        'badge' => ['1 jam lagi', 'warn'],           // [teks, ok|warn|danger]
        'rating' => '4,5', 'time' => '30 Menit Yang lalu',   // opsional
        'href' => '/jastip/1',                       // opsional: link ke detail
    ])
--}}
<article class="post-card {{ $class ?? '' }}">
    <div class="post-head">
        <img src="{{ asset('images/'.($avatar ?? 'avatar-budi.png')) }}" alt="" class="avatar">
        <span class="post-head__name">{{ $name ?? 'Budi Mulyadi' }}</span>
        <span class="post-head__rate">
            @include('components.icon', ['name' => 'star', 'class' => 'size-[14px] text-brand']){{ $rating ?? '4,5' }}
        </span>
        <span class="post-head__time">{{ $time ?? '30 Menit Yang lalu' }}</span>
    </div>

    <a href="{{ $href ?? route('pesen-jastip.detail-jastip') }}" class="block">
    <h2 class="post-title">{{ $title }}</h2>

    @isset($desc)
        <p class="post-desc">{{ $desc }}</p>
    @endisset

    @isset($items)
        <h3 class="post-items-label">Titipan tersedia</h3>
        <div class="flex flex-col gap-[9px]">
            @foreach ($items as [$nama, $harga])
                <div class="post-item"><span>{{ $nama }}</span><span>{{ $harga }}</span></div>
            @endforeach
        </div>
    @endisset

    @isset($photo)
        <img src="{{ asset('images/'.$photo) }}" alt="{{ $title }}" class="post-photo">
    @endisset
    </a>

    <div class="post-foot">
        @include('components.icon', ['name' => 'chat', 'class' => 'size-6'])
        @include('components.icon', ['name' => 'bookmark', 'class' => 'size-6'])
        @include('components.icon', ['name' => 'share', 'class' => 'size-6'])
        <span class="post-foot__note">Jastip akan ditutup</span>
        <span class="badge badge-{{ $badge[1] }}">{{ $badge[0] }}</span>
    </div>
</article>