{{-- UC-10 (Anggi - Melihat Status Pesanan): panel data GPS jastiper.
     Diletakkan di layout agar pelacakan lokasi berjalan di semua halaman jastiper,
     bukan hanya di halaman detail pembeli UC-08. --}}
@auth
    @php
        $idPesananGps = \App\Models\Pesanan::query()
            ->whereIn('status', ['diproses', 'diantar'])
            ->whereHas('postinganJastip', fn ($q) => $q->where('user_id', auth()->id()))
            ->pluck('id')
            ->values();
    @endphp

    @if ($idPesananGps->isNotEmpty())
        <div hidden
            data-gps-token="{{ csrf_token() }}"
            data-gps-template="{{ url('/pesanan') }}/:id/lokasi"
            data-gps-pesanan='@json($idPesananGps)'></div>
    @endif
@endauth
