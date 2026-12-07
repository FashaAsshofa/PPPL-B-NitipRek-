{{-- Figma: 1. Timeline (235:5171) --}}
@extends('layouts.app')

@section('title', 'Timeline')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/timeline.css'])
@endpush

@section('content')
    @include('components.home-header')

    <main class="timeline-feed">
        @isset($daftarJastip)
            @forelse ($daftarJastip as $jastip)
                @php
                    $masihBuka = $jastip->status_jastip === 'buka' && $jastip->deadline->isFuture();
                    $badge = $masihBuka
                        ? [$jastip->deadline->locale('id')->diffForHumans(null, \Carbon\CarbonInterface::DIFF_ABSOLUTE).' lagi', 'ok']
                        : ['Ditutup', 'danger'];
                    $items = $jastip->itemJastip->map(fn ($item) => [
                        $item->nama_item,
                        'Rp. '.number_format((float) $item->harga, 0, ',', '.'),
                    ]);
                @endphp
                @include('components.post-card', [
                    'preview' => false,
                    'name' => $jastip->user->name,
                    'title' => $jastip->judul,
                    'desc' => $jastip->deskripsi,
                    'createdAt' => $jastip->created_at?->locale('id')->diffForHumans(),
                    'locations' => $jastip->lokasiPostinganJastip->pluck('nama_lokasi')->implode(', '),
                    'items' => $items->isNotEmpty() ? $items : null,
                    'deadlineLabel' => $masihBuka ? 'Jastip akan ditutup' : null,
                    'badge' => $badge,
                    'href' => route('jastip.show', $jastip->id),
                ])
            @empty
                <p class="p-4 text-center">Belum ada postingan jastip.</p>
            @endforelse
        @else
            @php
                $deskripsi = 'Ayam bakar yang kami sajikan memiliki cita rasa yang luar biasa. Dimasak dengan bumbu rempah pilihan dan dibakar hingga sempurna, ayam ini menawarkan kombinasi rasa yang tak terlupakan, menjadikannya pilihan ideal untuk santapan bersama keluarga atau teman.';
                $posts = [
                    ['title' => 'Ayam Bakar Bu Karti', 'desc' => $deskripsi, 'photo' => 'ayam-bakar.png', 'badge' => ['1 jam lagi', 'warn']],
                    ['title' => 'Ayam Bakar Bu Nyam', 'desc' => 'Ayam Enak', 'class' => 'post-card--tall',
                     'items' => [['Ayam Goreng', 'Rp. 15.000'], ['Bebek Goreng', 'Rp. 18.000'], ['Telur Goreng', 'Rp. 10.000']],
                     'badge' => ['6 jam lagi', 'ok']],
                    ['title' => 'Ayam Goreng Pak Bon', 'desc' => str_replace('Ayam bakar', 'Ayam goreng', $deskripsi), 'photo' => 'ayam-goreng.png', 'badge' => ['15 menit lagi', 'danger']],
                ];
            @endphp
            @foreach ($posts as $post)
                @include('components.post-card', $post)
            @endforeach
        @endisset
    </main>

    <a href="{{ route('tambah-titip') }}" class="fab" aria-label="Buat jastip">
        @include('components.icon', ['name' => 'plus', 'class' => 'size-7'])
    </a>
@endsection

@section('bottom')
    @include('components.bottom-nav', ['active' => 'home'])
@endsection
