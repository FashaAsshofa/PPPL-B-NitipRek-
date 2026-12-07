{{-- Figma: 1. Timeline (235:5171) --}}
@extends('layouts.app')

@section('title', 'Timeline')
@section('hide_status_bar', true)

@push('page-css')
    @vite(['resources/css/pages/timeline.css'])
@endpush

@section('content')
    @include('components.home-header')

    @php
        $posts = collect($daftarJastip ?? [])->map(function ($j) {
            $deadline = \Carbon\Carbon::parse($j->deadline);
            $menit = (int) now()->diffInMinutes($deadline, false);   // negatif = sudah lewat

            if ($menit <= 0)        $badge = ['Ditutup', 'danger'];
            elseif ($menit < 60)    $badge = [$menit . ' menit lagi', 'danger'];
            elseif ($menit < 180)   $badge = [floor($menit / 60) . ' jam lagi', 'warn'];
            elseif ($menit < 1440)  $badge = [floor($menit / 60) . ' jam lagi', 'ok'];
            else                    $badge = [floor($menit / 1440) . ' hari lagi', 'ok'];

            // Rata-rata rating penitip dari tabel review_jastiper
            $r = \Illuminate\Support\Facades\DB::table('review_jastiper')
                    ->where('jastiper_id', $j->user_id)->avg('rating');

            $post = [
                'title'  => $j->judul,
                'desc'   => $j->deskripsi,
                'badge'  => $badge,
                'name'   => $j->user->name,
                'href'   => route('jastip.show', $j->id),
                'time'   => $j->created_at->locale('id')->diffForHumans(),
                'rating' => $r ? number_format($r, 1, ',', '.') : '-',
            ];

            if ($j->foto) {
                $post['photo'] = $j->foto;
            } else {
                $post['class'] = 'post-card--tall';
                $post['items'] = $j->itemJastip
                    ->map(fn ($i) => [$i->nama_item, 'Rp. ' . number_format($i->harga, 0, ',', '.')])
                    ->all();
            }

            return $post;
        })->all();
    @endphp

    <main class="timeline-feed">
        @forelse ($posts as $post)
            @include('components.post-card', $post)
        @empty
            <p style="text-align:center;padding:2rem">Belum ada jastip.</p>
        @endforelse
    </main>

    <a href="{{ route('tambah-titip') }}" class="fab" aria-label="Buat jastip">
        @include('components.icon', ['name' => 'plus', 'class' => 'size-7'])
    </a>
@endsection

@section('bottom')
    @include('components.bottom-nav', ['active' => 'home'])
@endsection