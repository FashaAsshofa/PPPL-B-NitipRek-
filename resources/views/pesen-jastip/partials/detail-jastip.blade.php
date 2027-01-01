{{-- Isi halaman Detail Jastip; dipakai juga sebagai latar popup "Titip sekarang". --}}
    @include('components.app-bar', ['title' => 'Detail Jastip'])

    @php
        $adaData = isset($jastip);

        if ($adaData) {
            $menu = $jastip->itemJastip->map(fn ($item) => [
                $item->nama_item,
                'Rp. '.number_format((float) $item->harga, 0, ',', '.'),
            ])->all();
            $nama = $jastip->user->name;
            $rating = $jastip->user->reviewDiterima()->avg('rating');
            $waktu = $jastip->created_at?->locale('id')->diffForHumans();
            $judul = $jastip->judul;
            $deskripsi = $jastip->deskripsi;
            $ongkir = 'Rp. '.number_format((float) $jastip->biaya_jasa, 0, ',', '.');
            $lokasi = $jastip->lokasiPostinganJastip->pluck('nama_lokasi')->implode(', ');
            $masihBuka = $jastip->status_jastip === 'buka' && $jastip->deadline->isFuture();
            $badge = $masihBuka
                ? [$jastip->deadline->locale('id')->diffForHumans(null, \Carbon\CarbonInterface::DIFF_ABSOLUTE).' lagi', 'ok']
                : ['Ditutup', 'danger'];
            $foto = $jastip->foto ? asset('storage/'.$jastip->foto) : null;
            $avatarUrl = $jastip->user->avatarUrl() ?? asset('images/avatar-budi.png');
        } else {
            $menu = [
                ['Nasi Goreng Spesial', 'Rp. 15.000'],
                ['Ayam Goreng Bakar', 'Rp. 15.000'],
                ['Es Jeruk Nawar', 'Rp. 5.000'],
                ['Es Teh Nawar', 'Rp. 5.000'],
            ];
            $nama = 'Budi Mulyadi';
            $rating = 4.5;
            $waktu = '30 Menit Yang lalu';
            $judul = 'Ayam Bakar Bu Karti';
            $deskripsi = 'Ayam bakar yang kami sajikan memiliki cita rasa yang luar biasa. Dimasak dengan bumbu rempah pilihan dan dibakar hingga sempurna, ayam ini menawarkan kombinasi rasa yang menggugah selera. Setiap gigitan memberikan kelezatan yang tak terlupakan, menjadikannya pilihan ideal untuk santapan bersama keluarga atau teman.';
            $ongkir = 'Rp. 2.000';
            $lokasi = 'Warung Nikmat Sejahtera 98';
            $masihBuka = true;
            $badge = ['6 jam lagi', 'ok'];
            $foto = asset('images/ayam-bakar.png');
            $avatarUrl = asset('images/avatar-budi.png');
        }
    @endphp

    <main class="post-card detail-jastip">
        <div class="post-head">
            <img src="{{ $avatarUrl }}" alt="{{ $nama }}" class="avatar">
            <span class="post-head__name">{{ $nama }}</span>
            <span class="post-head__rate">
                @include('components.icon', ['name' => 'star', 'class' => 'size-[14px] text-brand']){{ $rating ? number_format((float) $rating, 1, ',', '.') : '-' }}
            </span>
            <span class="post-head__time">{{ $waktu }}</span>
        </div>

        <h2 class="post-title">{{ $judul }}</h2>
        <p class="post-desc">{{ $deskripsi }}</p>

        @if ($foto)
            <img src="{{ $foto }}" alt="{{ $judul }}" class="post-photo">
        @endif

        <div class="mt-[18px]">
            @foreach ($menu as [$namaItem, $harga])
                <div class="menu-row"><span>{{ $namaItem }}</span><span>{{ $harga }}</span></div>
            @endforeach
            <div class="divider-inset"></div>
            <div class="menu-row"><span>Harga Ongkir</span><span>{{ $ongkir }}</span></div>
            <div class="divider-inset"></div>
            <div class="loc-row">
                @include('components.icon', ['name' => 'pin', 'class' => 'size-5 text-brand'])
                <span>{{ $lokasi }}</span>
            </div>
        </div>

        <div class="mt-2 flex flex-col gap-2">
            @if (! $adaData)
                <a href="{{ route('pesen-jastip.popup-titip-sekarang') }}" class="btn btn-primary">Titip Sekarang</a>
            @elseif ($jastip->user_id === auth()->id())
                <a href="{{ route('dashboard.calon-pembeli', $jastip->id) }}" class="btn btn-primary">Kelola di Dashboard Jastip</a>
            @elseif ($masihBuka)
                <a href="{{ route('pesanan.kustomisasi', $jastip->id) }}" class="btn btn-primary">Titip Sekarang</a>
            @else
                <span class="btn btn-soft">Jastip sudah ditutup</span>
            @endif
            <a href="{{ url('/ui/chat/percakapan') }}" class="btn btn-soft">Hubungi Jastiper</a>
        </div>

        <div class="post-foot">
            @include('components.icon', ['name' => 'chat', 'class' => 'size-6'])
            @include('components.icon', ['name' => 'bookmark', 'class' => 'size-6'])
            @include('components.icon', ['name' => 'share', 'class' => 'size-6'])
            <span class="post-foot__note">{{ $masihBuka ? 'Jastip akan ditutup' : 'Jastip' }}</span>
            <span class="badge badge-{{ $badge[1] }}">{{ $badge[0] }}</span>
        </div>
    </main>
