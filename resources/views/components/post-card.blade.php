{{--
    Kartu postingan jastip (timeline).
    @include('components.post-card', [
        'name' => 'Budi Mulyadi', 'avatar' => 'avatar-budi.png', 'title' => '...',
        'desc' => '...', 'photo' => 'ayam-bakar.png',
        'items' => [['Ayam Goreng', 'Rp. 15.000']],  // opsional: daftar "Titipan tersedia"
        'badge' => ['1 jam lagi', 'warn'],           // [teks, ok|warn|danger]
    ])
--}}
<article class="post-card {{ $class ?? '' }}">
    <div class="post-head">
        @if ($preview ?? true)
            <img src="{{ asset('images/'.($avatar ?? 'avatar-budi.png')) }}" alt="" class="avatar">
        @elseif (! empty($avatarUrl))
            <img src="{{ $avatarUrl }}" alt="{{ $name ?? '' }}" class="avatar">
        @else
            @include('components.icon', ['name' => 'user', 'class' => 'size-7'])
        @endif
        <span class="post-head__name">{{ $name ?? 'Budi Mulyadi' }}</span>
        @if ($preview ?? true)
            <span class="post-head__rate">
                @include('components.icon', ['name' => 'star', 'class' => 'size-[14px] text-brand'])4,5
            </span>
            <span class="post-head__time">30 Menit Yang lalu</span>
        @else
            @if (! empty($rating))
                <span class="post-head__rate">@include('components.icon', ['name' => 'star', 'class' => 'size-[14px] text-brand']){{ number_format($rating, 1, ',') }}</span>
            @endif
            <span class="post-head__time">{{ $createdAt ?? '' }}</span>
        @endif
    </div>

    <a href="{{ $href ?? route('pesen-jastip.detail-jastip') }}" class="block">
    <h2 class="post-title">{{ $title }}</h2>

    @isset($desc)
        <p class="post-desc">{{ $desc }}</p>
    @endisset
    @if (! empty($locations))
        <p class="post-desc">{{ $locations }}</p>
    @endif

    @isset($items)
        <h3 class="post-items-label">Titipan tersedia</h3>
        <div class="flex flex-col gap-[9px]">
            @foreach ($items as [$nama, $harga])
                <div class="post-item"><span>{{ $nama }}</span><span>{{ $harga }}</span></div>
            @endforeach
        </div>
    @endisset

    @if (! empty($photoUrl))
        <img src="{{ $photoUrl }}" alt="{{ $title }}" class="post-photo">
    @endif

    @isset($photo)
        <img src="{{ asset('images/'.$photo) }}" alt="{{ $title }}" class="post-photo">
    @endisset
    </a>

    <div class="post-foot">
        @include('components.icon', ['name' => 'chat', 'class' => 'size-6'])
        @include('components.icon', ['name' => 'bookmark', 'class' => 'size-6'])
        @include('components.icon', ['name' => 'share', 'class' => 'size-6'])
        <span class="post-foot__note">{{ ($preview ?? true) ? 'Jastip akan ditutup' : $deadlineLabel }}</span>
        <span class="badge badge-{{ $badge[1] }}">{{ $badge[0] }}</span>
    </div>
</article>
