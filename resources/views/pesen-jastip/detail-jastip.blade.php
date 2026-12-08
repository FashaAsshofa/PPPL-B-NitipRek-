{{-- Figma: 1.2 Detail Jastip (200:2345) --}}
@extends('layouts.app')

@section('title', 'Detail Jastip')

@push('page-css')
@vite(['resources/css/pages/detail-jastip.css'])
@endpush

@section('content')
@include('components.app-bar', ['title' => 'Detail Jastip'])

@php
    $deadline = \Carbon\Carbon::parse($jastip->deadline);
    $menit = (int) now()->diffInMinutes($deadline, false);
    $tutup = $menit <= 0 || $jastip->status_jastip !== 'buka';

    if ($tutup)             { $badgeTeks = 'Ditutup';                       $badgeKelas = 'danger'; }
    elseif ($menit < 60)    { $badgeTeks = $menit . ' menit lagi';          $badgeKelas = 'danger'; }
    elseif ($menit < 180)   { $badgeTeks = floor($menit / 60) . ' jam lagi'; $badgeKelas = 'warn'; }
    elseif ($menit < 1440)  { $badgeTeks = floor($menit / 60) . ' jam lagi'; $badgeKelas = 'ok'; }
    else                    { $badgeTeks = floor($menit / 1440) . ' hari lagi'; $badgeKelas = 'ok'; }

    $r = \Illuminate\Support\Facades\DB::table('review_jastiper')
            ->where('jastiper_id', $jastip->user_id)->avg('rating');
    $rating = $r ? number_format($r, 1, ',', '.') : '-';
    $rp = fn ($n) => 'Rp. ' . number_format($n, 0, ',', '.');
@endphp

<main class="post-card detail-jastip">
<div class="post-head">
<img src="{{ asset('images/avatar-budi.png') }}" alt="" class="avatar">
<span class="post-head__name">{{ $jastip->user->name }}</span>
<span class="post-head__rate">
@include('components.icon', ['name' => 'star', 'class' => 'size-[14px] text-brand']){{ $rating }}
</span>
<span class="post-head__time">{{ $jastip->created_at->locale('id')->diffForHumans() }}</span>
</div>

<h2 class="post-title">{{ $jastip->judul }}</h2>
<p class="post-desc">{{ $jastip->deskripsi }}</p>

@if ($jastip->foto)
<img src="{{ asset('images/' . $jastip->foto) }}" alt="{{ $jastip->judul }}" class="post-photo">
@endif

<div class="mt-[18px]">
@foreach ($itemJastipTersedia as $item)
<div class="menu-row"><span>{{ $item->nama_item }}</span><span>{{ $rp($item->harga) }}</span></div>
@endforeach
<div class="divider-inset"></div>
<div class="menu-row"><span>Harga Ongkir</span><span>{{ $rp($jastip->biaya_jasa) }}</span></div>
<div class="divider-inset"></div>
<div class="loc-row">
@include('components.icon', ['name' => 'pin', 'class' => 'size-5 text-brand'])
<span>{{ $jastip->lokasiPostinganJastip->pluck('nama_lokasi')->join(', ') }}</span>
</div>
</div>

<div class="mt-2 flex flex-col gap-2">
@if ($tutup)
<span class="btn btn-soft" style="opacity:.6;pointer-events:none">Jastip sudah ditutup</span>
@else
<a href="{{ route('pesanan.kustomisasi', $jastip->id) }}" class="btn btn-primary">Titip Sekarang</a>
@endif
<a href="{{ url('/ui/chat/percakapan') }}" class="btn btn-soft">Hubungi Jastiper</a>
</div>

<div class="post-foot">
@include('components.icon', ['name' => 'chat', 'class' => 'size-6'])
@include('components.icon', ['name' => 'bookmark', 'class' => 'size-6'])
@include('components.icon', ['name' => 'share', 'class' => 'size-6'])
<span class="post-foot__note">Jastip akan ditutup</span>
<span class="badge badge-{{ $badgeKelas }}">{{ $badgeTeks }}</span>
</div>
</main>
@endsection