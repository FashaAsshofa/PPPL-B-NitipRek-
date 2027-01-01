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
            @forelse ($daftarJastip as $jastip)
                @php
                    $masihBuka = $jastip->masihBuka();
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
                    'avatarUrl' => $jastip->user->avatarUrl(),
                    'rating' => $jastip->user->reviewDiterima->avg('rating'),
                    'photoUrl' => $jastip->foto ? asset('storage/'.$jastip->foto) : null,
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
                <div class="p-6 text-center text-sm text-mute">
                    <p>{{ ($cari ?? '') !== '' || ($tag ?? '') !== '' || ($status ?? '') !== '' ? 'Tidak ada jastip yang cocok.' : 'Belum ada postingan jastip.' }}</p>
                    @if (($cari ?? '') !== '' || ($tag ?? '') !== '' || ($status ?? '') !== '')
                        <a href="{{ route('timeline.index') }}" class="mt-2 inline-block font-semibold text-brand">Reset filter</a>
                    @endif
                </div>
            @endforelse
    </main>

    <a href="{{ route('jastip.create') }}" class="fab" aria-label="Buat jastip">
        @include('components.icon', ['name' => 'plus', 'class' => 'size-7'])
    </a>
@endsection

@section('bottom')
    @include('components.bottom-nav', ['active' => 'home'])
@endsection
