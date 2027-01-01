{{-- Dipakai di dalam form metode pembayaran (UC-15) --}}
<div id="daftar-metode" class="pay-accounts !mt-[14px]"></div>
{{-- Figma hi-fi (Tambahkan QRIS): satu baris "Tambahkan Bank/e-Wallet +"; isian muncul saat baris diklik. --}}
<div class="mt-3 flex flex-col gap-2">
    <div id="isian-metode" class="flex flex-col gap-2" hidden>
        <input id="nama_bank" class="field-row" placeholder="Nama Bank/e-Wallet">
        <input id="no_rekening" class="field-row" placeholder="Nomor rekening" inputmode="numeric">
    </div>
    <button type="button" class="field-row field-row--hint form-row" onclick="klikTambahMetode()">
        <span>Tambahkan Bank/e-Wallet</span>@include('components.icon', ['name' => 'plus', 'class' => 'field-row__plus size-[15px]'])
    </button>
</div>
<div class="pay-actions">
    <button type="submit" class="btn btn-primary">Lanjut</button>
</div>

@push('scripts')
    <script>
        // UC-15 (SD 6.1): tambah satu baris bank/e-wallet di halaman.
        function tambahBarisMetode(nama_bank, no_rekening) {
            if (!nama_bank.trim() || !no_rekening.trim()) return;

            const i = document.querySelectorAll('#daftar-metode .pay-account').length;
            const baris = document.createElement('div');
            baris.className = 'pay-account';
            for (const [kunci, nilai] of [['nama_bank', nama_bank], ['no_rekening', no_rekening]]) {
                const teks = document.createElement('span');
                teks.textContent = nilai;
                const isian = Object.assign(document.createElement('input'), { type: 'hidden', name: `metode[${i}][${kunci}]`, value: nilai });
                baris.append(teks, isian);
            }
            document.querySelector('#daftar-metode').append(baris);
            document.querySelector('#nama_bank').value = '';
            document.querySelector('#no_rekening').value = '';
            document.querySelector('#isian-metode').hidden = true;
        }

        // 6 Klik Tambahkan Bank/e-Wallet: klik pertama membuka isian, klik berikutnya menambahkan baris.
        function klikTambahMetode() {
            const isian = document.querySelector('#isian-metode');
            const nama = document.querySelector('#nama_bank').value;
            const nomor = document.querySelector('#no_rekening').value;

            if (isian.hidden || !nama.trim() || !nomor.trim()) {
                isian.hidden = false;
                document.querySelector(nama.trim() ? '#no_rekening' : '#nama_bank').focus();
                return;
            }
            tambahBarisMetode(nama, nomor);
        }

        // Rekening yang sudah ditambahkan tetap ada setelah unggah QRIS.
        @json(array_values((array) old('metode', []))).forEach((m) => tambahBarisMetode(m.nama_bank ?? '', m.no_rekening ?? ''));

        // Enter di kolom rekening menambah baris, bukan langsung memposting.
        document.querySelectorAll('#nama_bank, #no_rekening').forEach((kolom) => kolom.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter') return;
            event.preventDefault();
            tambahBarisMetode(document.querySelector('#nama_bank').value, document.querySelector('#no_rekening').value);
        }));
    </script>
@endpush
