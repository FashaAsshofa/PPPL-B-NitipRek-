import './bootstrap';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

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
            mulaiPelacakanGps();
            mulaiPetaPengantaran();
        } catch {
            // Koneksi putus sesaat: dicoba lagi pada putaran berikutnya.
        }
    }, 2000);
}

// Pelacakan GPS otomatis: jastiper hanya mengirim koordinat, status diputuskan di server.
// Izin diminta otomatis ketika halaman pembeli dibuka; tidak ada tombol ubah status.
let timerPelacakanGps = null;
let pengirimanGpsBerjalan = false;

function hentikanPelacakanGps() {
    if (timerPelacakanGps !== null) {
        clearInterval(timerPelacakanGps);
        timerPelacakanGps = null;
    }
}

function mulaiPelacakanGps() {
    hentikanPelacakanGps();

    const panel = document.querySelector('[data-gps-pesanan]');
    if (!panel || !navigator.geolocation) return;

    const ids = JSON.parse(panel.dataset.gpsPesanan || '[]');
    if (!ids.length) return;

    const kirim = () => {
        if (document.hidden || pengirimanGpsBerjalan) return;
        pengirimanGpsBerjalan = true;

        navigator.geolocation.getCurrentPosition(
            async ({ coords }) => {
                try {
                    if (coords.accuracy > 100) return;

                    const isi = JSON.stringify({
                        lat: coords.latitude,
                        lng: coords.longitude,
                        accuracy: coords.accuracy,
                    });

                    await Promise.all(ids.map((id) => fetch(
                        panel.dataset.gpsTemplate.replace(':id', id),
                        {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': panel.dataset.gpsToken,
                            },
                            body: isi,
                        }
                    )));
                } catch {
                    // Jaringan sesaat putus: dicoba lagi pada putaran berikutnya.
                } finally {
                    pengirimanGpsBerjalan = false;
                }
            },
            (error) => {
                pengirimanGpsBerjalan = false;
                if (error.code === error.PERMISSION_DENIED) hentikanPelacakanGps();
            },
            { enableHighAccuracy: true, maximumAge: 3000, timeout: 8000 }
        );
    };

    kirim();
    timerPelacakanGps = setInterval(kirim, 5000);
}

mulaiPelacakanGps();

// Peta live pengantaran di halaman progres pembeli (tahap "Jastiper menuju lokasimu"):
// pin tujuan pembeli + posisi terakhir jastiper yang diperbarui berkala.
const svgMakan = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3v6.500a2 2 0 0 0 4 0V3M9 11.500V21"/><path d="M16 3c-1.500 1.700-2.100 3.600-2.100 5.700 0 1.400.9 2.300 2.100 2.300s2.100-.9 2.100-2.300c0-2.100-.6-4-2.100-5.700ZM16 11v10"/></svg>';
const svgPinTujuan = '<svg viewBox="0 0 48 76" xmlns="http://www.w3.org/2000/svg"><rect x="11" y="42" width="24" height="33" rx="12" fill="#a7e0b8" opacity=".75"/><path d="M23.500 3C13.800 3 6 10.800 6 20.400c0 12.300 14.300 23.900 16.800 28.700a.8.8 0 0 0 1.400 0c2.500-4.800 16.800-16.400 16.800-28.700C41 10.800 33.200 3 23.500 3Z" fill="#ff6e37"/><circle cx="23.500" cy="20" r="5.600" fill="#fff"/></svg>';

let petaPengantaran = null;
let penandaTujuan = null;
let penandaJastiper = null;
let timerPetaPengantaran = null;

function hentikanPetaPengantaran() {
    if (timerPetaPengantaran !== null) {
        clearInterval(timerPetaPengantaran);
        timerPetaPengantaran = null;
    }
    if (petaPengantaran) {
        petaPengantaran.remove();
        petaPengantaran = null;
    }
    penandaTujuan = null;
    penandaJastiper = null;
}

function ikonJastiper(urlMaskot) {
    return L.divIcon({
        className: 'peta-marka',
        html: `<div class="peta-jastiper"><img class="peta-jastiper__foto" src="${urlMaskot}" alt=""><span class="peta-jastiper__makan">${svgMakan}</span></div>`,
        iconSize: [82, 62],
        iconAnchor: [34, 50],
    });
}

function ikonTujuan() {
    return L.divIcon({
        className: 'peta-marka',
        html: `<div class="peta-tujuan">${svgPinTujuan}</div>`,
        iconSize: [48, 76],
        iconAnchor: [24, 57],
    });
}

function mulaiPetaPengantaran() {
    const wadah = document.querySelector('[data-peta-pengantaran]');
    if (!wadah) {
        hentikanPetaPengantaran();
        return;
    }

    hentikanPetaPengantaran();

    const tujuan = L.latLng(Number(wadah.dataset.tujuanLat), Number(wadah.dataset.tujuanLng));
    const latAwal = wadah.dataset.jastiperLat;
    const lngAwal = wadah.dataset.jastiperLng;
    const adaAwal = latAwal !== '' && lngAwal !== '' && !Number.isNaN(Number(latAwal)) && !Number.isNaN(Number(lngAwal));

    petaPengantaran = L.map(wadah, {
        zoomControl: false,
        attributionControl: true,
        scrollWheelZoom: false,
        doubleClickZoom: false,
        keyboard: false,
    });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(petaPengantaran);

    penandaTujuan = L.marker(tujuan, { icon: ikonTujuan(), interactive: false, zIndexOffset: 200 }).addTo(petaPengantaran);

    const aturPosisi = (posisi, pertama = false) => {
        if (!penandaJastiper) {
            penandaJastiper = L.marker(posisi, {
                icon: ikonJastiper(wadah.dataset.maskotUrl),
                interactive: false,
                zIndexOffset: 300,
            }).addTo(petaPengantaran);
        } else {
            penandaJastiper.setLatLng(posisi);
        }
        if (pertama || !petaPengantaran.getBounds().contains(posisi)) {
            petaPengantaran.fitBounds(L.latLngBounds([tujuan, posisi]), {
                paddingTopLeft: [44, 78],
                paddingBottomRight: [44, 36],
                maxZoom: 17,
            });
        }
    };

    if (adaAwal) {
        aturPosisi(L.latLng(Number(latAwal), Number(lngAwal)), true);
    } else {
        petaPengantaran.setView(tujuan, 16);
    }

    const muat = async () => {
        if (document.hidden || !document.body.contains(wadah)) return;
        try {
            const { data } = await window.axios.get(wadah.dataset.lokasiUrl);
            if (!data.ada || !document.body.contains(wadah)) return;
            const posisi = L.latLng(Number(data.lat), Number(data.lng));
            if (penandaJastiper && penandaJastiper.getLatLng().equals(posisi)) return;
            aturPosisi(posisi, penandaJastiper === null);
        } catch {
            // Koneksi putus sesaat: dicoba lagi pada putaran berikutnya.
        }
    };

    timerPetaPengantaran = setInterval(muat, 3000);
    muat();
}

mulaiPetaPengantaran();
