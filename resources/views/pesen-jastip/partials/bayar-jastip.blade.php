{{-- Isi halaman Pembayaran; dipakai juga sebagai latar popup bukti pembayaran. --}}
    @include('components.app-bar', ['title' => 'Pembayaran'])
    @includeWhen($tampilkanPesan ?? false, 'components.pesan')

    @php
        // Dari PembayaranController@show_detail_pembayaran ($pesanan, $daftarMetodePembayaran, $totalBayar).
        // Tanpa data (rute pratinjau lama), tampilan statis tetap dipakai.
        $adaData = isset($pesanan);

        // Popup bukti bayar hanya mengirim $pesanan; lengkapi sendiri bila perlu.
        if ($adaData && ! isset($daftarMetodePembayaran)) {
            $daftarMetodePembayaran = $pesanan->postinganJastip->metodePembayaran;
            $totalBayar = $pesanan->total_bayar;
        }

        if ($adaData) {
            $qris = $daftarMetodePembayaran->firstWhere('jenis', 'qris');
            $gambarQris = $qris ? ($qris->gambar_qris ? asset('storage/'.$qris->gambar_qris) : asset('images/qris.png')) : null;
            $rekening = $daftarMetodePembayaran->where('jenis', 'transfer')->map(function ($metode) {
                // nomor_rekening disimpan sebagai "BANK - nomor".
                $bagian = array_map('trim', explode(' - ', (string) $metode->nomor_rekening, 2));

                return [$bagian[0], $bagian[1] ?? ''];
            })->values()->all();
            $total = 'Rp. '.number_format((float) $totalBayar, 0, ',', '.');
        } else {
            $gambarQris = asset('images/qris.png');
            $rekening = [['BNI', '5052626888'], ['ShopeePay', '95955585855'], ['Gopay', '0859441252658']];
        }
    @endphp

    <main class="pay-card">
        @if ($gambarQris)
            <h2 class="pay-card__title">QRIS Seller</h2>
            <div class="pay-qris"><img src="{{ $gambarQris }}" alt="QRIS Pribadi" @if ($adaData && $qris?->gambar_qris) class="!static !h-full !w-full object-contain" @endif></div>
        @endif

        <div class="pay-accounts">
            @foreach ($rekening as [$bank, $nomor])
                <div class="pay-account"><span>{{ $bank }}</span><span>{{ $nomor }}</span></div>
            @endforeach
            @if ($adaData)
                <div class="pay-account"><span>Total Bayar</span><span>{{ $total }}</span></div>
            @endif
        </div>

        <div class="pay-actions">
            <a href="{{ $adaData ? route('pembayaran.bukti', $pesanan->id) : route('pesen-jastip.popup-bukti-pembayaran') }}" class="btn btn-primary">Upload Bukti Pembayaran</a>
        </div>
    </main>
