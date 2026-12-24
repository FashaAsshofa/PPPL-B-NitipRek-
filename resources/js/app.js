import './bootstrap';

// Tombol "tambah baris" (lokasi dan menu template) serta pengatur jumlah pesanan.
document.addEventListener('click', (event) => {
    const tambah = event.target.closest('[data-tambah]:not([data-tambah=""])');
    if (tambah) {
        const daftar = document.querySelector(`[data-daftar="${tambah.dataset.tambah}"]`);
        const baris = daftar.lastElementChild.cloneNode(true);
        const nomor = daftar.children.length;
        [baris, ...baris.querySelectorAll('input')].filter((el) => el.matches('input')).forEach((input) => {
            input.value = '';
            input.name = input.name.replace(/\[\d+\]/, `[${nomor}]`);
        });
        daftar.append(baris);
    }

    const langkah = event.target.closest('[data-langkah]');
    if (langkah) {
        const jumlah = langkah.parentElement.querySelector('input[readonly]');
        jumlah.value = Math.max(0, Number(jumlah.value) + Number(langkah.dataset.langkah));
    }
});

// Nama file yang dipilih tampil di tombol "Tambahkan Foto".
document.addEventListener('change', (event) => {
    if (event.target.type !== 'file') return;
    const label = event.target.closest('label')?.querySelector('[data-nama-foto]');
    if (label) label.textContent = event.target.files[0]?.name ?? 'Tambahkan Foto';
});

// Bintang pada popup penilaian.
document.addEventListener('change', (event) => {
    const form = event.target.closest('.nr-rating');
    form?.querySelectorAll('label span').forEach((star, index) => {
        star.textContent = index < Number(event.target.value) ? '★' : '☆';
    });
});

// Real time: tiap 2 detik cek nomor versi data; bila berubah, muat ulang isi layar tanpa refresh.
let versi = document.body.dataset.versi;
if (versi !== undefined && !('statis' in document.body.dataset)) {
    setInterval(async () => {
        if (document.hidden || document.querySelector('dialog[open]')) return;
        try {
            const { data } = await window.axios.get('/sinkron');
            if (String(data.versi) === versi) return;
            const halaman = await window.axios.get(window.location.href);
            const baru = new DOMParser().parseFromString(halaman.data, 'text/html').querySelector('.screen');
            document.querySelector('.screen').replaceWith(baru);
            versi = String(data.versi);
        } catch {
            // Koneksi putus sesaat: dicoba lagi pada putaran berikutnya.
        }
    }, 2000);
}
