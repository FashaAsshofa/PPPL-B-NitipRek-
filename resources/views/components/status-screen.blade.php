{{-- Layar status: maskot + judul + tombol kembali. Dipakai Tunggu, ACC, dan Berhasil diposting. --}}
<main class="status-page {{ $class ?? '' }}">
    <img src="{{ asset('images/maskot-'.$maskot.'.png') }}" alt="" class="status-page__mascot">
    <h1 class="status-page__title">{!! $judul !!}</h1>
    <div class="status-page__action">
        <a href="{{ $tujuan ?? route('timeline') }}" class="btn btn-primary btn-lg">{{ ($maskot === 'acc' && isset($pesanan)) ? 'Lihat pesanan' : 'Kembali ke timeline' }}</a>
    </div>
</main>
