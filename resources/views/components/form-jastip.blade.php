{{-- Form buat jastip (halaman 1): judul, deskripsi, menu, lokasi, ongkir, batas waktu, tag --}}
@php
    $menuAwal = old('menu', $menu ?? []);
    if (empty($menuAwal)) {
        $menuAwal = [['nama_produk' => '', 'harga' => '']];
    }

    $lokasiAwal = old('lokasi');
    if (empty($lokasiAwal)) {
        $lokasiAwal = isset($dataTemplate)
            ? $dataTemplate->lokasiTemplateJastip->pluck('nama_lokasi')->all()
            : [];
    }
    $lokasiAwal = (array) $lokasiAwal;
    if (empty($lokasiAwal)) {
        $lokasiAwal = [''];
    }
@endphp

<style>
    .fj-input { width: 100%; padding: 10px 14px; border: 1px solid #e5e5e5; border-radius: 999px; margin-bottom: 8px; background: #fff; }
    .fj-area { width: 100%; padding: 12px 14px; border: 1px solid #e5e5e5; border-radius: 16px; margin-bottom: 8px; background: #fff; }
    .fj-judul { font-size: 22px; font-weight: 600; margin-bottom: 8px; }
    .fj-label { display: block; font-weight: 600; margin: 14px 0 6px; }
    .fj-baris { display: flex; gap: 8px; }
    .fj-chip { display: inline-block; padding: 6px 14px; border-radius: 999px; background: #e57a46; color: #fff; font-size: 13px; margin: 0 6px 6px 0; }
</style>

<main style="padding:0 16px 24px">
    @if ($errors->any())
        <div style="color:#c0392b;font-size:13px;margin-bottom:10px">
            @foreach ($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    @if (!empty($daftarTemplate) && count($daftarTemplate))
        <div style="margin:8px 0">
            <span class="fj-label">Pakai template</span>
            @foreach ($daftarTemplate as $t)
                <a href="{{ route('jastip.template', $t->id) }}" class="fj-chip">{{ $t->judul ?? ('Template ' . $t->id) }}</a>
            @endforeach
        </div>
    @endif

    <form id="form-jastip" method="POST" action="{{ route('jastip.validasi') }}">
        @csrf

        <input class="fj-input fj-judul" name="judul" placeholder="Tambahkan judul..." maxlength="255"
               value="{{ old('judul', $dataTemplate->judul ?? '') }}">
        <textarea class="fj-area" name="deskripsi" rows="5" placeholder="Tambahkan deskripsi...">{{ old('deskripsi', $dataTemplate->deskripsi ?? '') }}</textarea>

        <span class="fj-label">Menu</span>
        <div id="menu-rows">
            @foreach ($menuAwal as $i => $m)
                <div class="fj-baris baris-menu">
                    <input class="fj-input" name="menu[{{ $i }}][nama_produk]" placeholder="Nama produk" value="{{ $m['nama_produk'] ?? '' }}">
                    <input class="fj-input" name="menu[{{ $i }}][harga]" type="number" min="0" step="any" placeholder="Harga" value="{{ $m['harga'] ?? '' }}">
                </div>
            @endforeach
        </div>
        <button type="button" id="tambah-menu" class="btn btn-soft">+ Tambah menu</button>

        <span class="fj-label">Lokasi</span>
        <div id="lokasi-rows">
            @foreach ($lokasiAwal as $lok)
                <div class="baris-lokasi">
                    <input class="fj-input" name="lokasi[]" placeholder="Contoh: Asrama Putra" value="{{ $lok }}">
                </div>
            @endforeach
        </div>
        <button type="button" id="tambah-lokasi" class="btn btn-soft">+ Tambah lokasi</button>

        <span class="fj-label">Harga ongkir</span>
        <input class="fj-input" name="ongkir" type="number" min="0" step="any" placeholder="Contoh: 3000" value="{{ old('ongkir') }}">

        <span class="fj-label">Batas waktu jastip</span>
        <input class="fj-input" name="batas_waktu" type="datetime-local" value="{{ old('batas_waktu') }}">

        <span class="fj-label">Tag item (opsional)</span>
        <input class="fj-input" name="tag" placeholder="Makanan / Minuman / Jajanan" maxlength="255" value="{{ old('tag') }}">

        <button type="submit" class="btn btn-primary" style="margin-top:12px;width:100%">Lanjut</button>
    </form>
</main>

<script>
(function () {
    var form = document.getElementById('form-jastip');
    var menuBox = document.getElementById('menu-rows');
    var lokasiBox = document.getElementById('lokasi-rows');
    var n = 1000;

    document.getElementById('tambah-menu').addEventListener('click', function () {
        var baris = document.createElement('div');
        baris.className = 'fj-baris baris-menu';
        baris.innerHTML =
            '<input class="fj-input" name="menu[' + n + '][nama_produk]" placeholder="Nama produk">' +
            '<input class="fj-input" name="menu[' + n + '][harga]" type="number" min="0" step="any" placeholder="Harga">';
        n++;
        menuBox.appendChild(baris);
    });

    document.getElementById('tambah-lokasi').addEventListener('click', function () {
        var baris = document.createElement('div');
        baris.className = 'baris-lokasi';
        baris.innerHTML = '<input class="fj-input" name="lokasi[]" placeholder="Nama lokasi">';
        lokasiBox.appendChild(baris);
    });

    // Buang baris kosong sebelum dikirim supaya tidak ikut divalidasi.
    form.addEventListener('submit', function () {
        menuBox.querySelectorAll('.baris-menu').forEach(function (b) {
            var inputs = b.querySelectorAll('input');
            if (!inputs[0].value.trim() && !inputs[1].value.trim()) { b.remove(); }
        });
        lokasiBox.querySelectorAll('.baris-lokasi').forEach(function (b) {
            if (!b.querySelector('input').value.trim()) { b.remove(); }
        });
    });
})();
</script>