# NitipRek! — Jasa Titip Asrama

**NitipRek!** adalah aplikasi web **jasa titip (jastip) asrama mahasiswa** berbasis **Laravel 12** dengan tampilan *mobile-first*. Aplikasi ini dibuat untuk menggantikan pengelolaan jastip manual di grup chat dengan satu platform terpusat yang transparan bagi pembeli (*buyer*) sekaligus efisien bagi penjual (*jastiper/seller*).

---

## Tim Pengembang (Kelompok 10 — PPPL)

| Nama | NRP | Cakupan Use Case |
| --- | --- | --- |
| Muhammad Fasha Asshofa | 5026241095 | UC-01 – UC-04 |
| Aiman Rediansyah Abd. Azis | 5026241068 | UC-05 – UC-08 |
| Anggraita Prabawati | 5026241103 | UC-09 – UC-12 |
| Widda Farrah Kayla | 5026241119 | UC-13 – UC-16 |

---

## Fitur Utama & Peta Use Case

| Kode | Fitur / Use Case | Peran |
| --- | --- | --- |
| **UC-01** | Pendaftaran akun baru | Pembeli, Penjual |
| **UC-02** | Login ke aplikasi (+ fitur Logout dengan konfirmasi) | Pembeli, Penjual |
| **UC-03** | Edit informasi akun, popup ubah password, & hapus akun | Pembeli, Penjual |
| **UC-04** | Melihat timeline daftar jastip, pencarian, filter kategori/status & urutan | Pembeli |
| **UC-05** | Melihat detail spesifikasi menu, ongkir, lokasi, dan harga jastip | Pembeli |
| **UC-06** | Kustomisasi dan pemesanan jastip (item, jumlah, catatan) | Pembeli |
| **UC-07** | Pembayaran (transfer/QRIS) dan unggah bukti pembayaran | Pembeli |
| **UC-08** | Melihat daftar pembeli terverifikasi dan detail alamat pengantaran | Penjual |
| **UC-09** | Mengakses Dashboard Jastip dengan filter status (*tersedia*, *proses*, *selesai*, *gagal*) | Penjual |
| **UC-10** | Melihat progres pesanan (*real-time* GPS + peta live Leaflet), batal pesanan, & beri rating jastiper | Pembeli |
| **UC-11** | Melihat daftar calon pembeli (menunggu verifikasi pembayaran) | Penjual |
| **UC-12** | Melihat detail postingan jastip milik sendiri | Penjual |
| **UC-13** | Melihat riwayat pesanan dengan filter tab status | Pembeli |
| **UC-14** | Mengelola Template Jastip (buat, lihat detail, edit, hapus) | Penjual |
| **UC-15** | Membuat postingan jastip baru (dengan/tanpa template) beserta metode pembayaran (QRIS/transfer) & tutup jastip | Penjual |
| **UC-16** | Memeriksa bukti pembayaran, menghubungi pembeli, dan memverifikasi pembayaran (dengan notifikasi otomatis) | Penjual |

### Fitur Tambahan
- **Pelacakan Pengantaran Otomatis Berbasis GPS:** status pengantaran bergerak otomatis (`diproses` → `diantar` → `selesai`) berdasarkan jarak Haversine + *debounce* serta deteksi lokasi jastip, lengkap dengan **peta live Leaflet** di halaman progres pembeli.
- **Sinkronisasi Otomatis (`/sinkron`):** halaman yang terbuka memuat ulang data secara otomatis ketika ada pembaruan status atau lokasi.

---

## Tech Stack

- **Backend:** PHP `^8.2`, Laravel `^12.0`, Eloquent ORM
- **Frontend:** Blade Templates, Tailwind CSS `^4.3`, Vite `^7.0`, Axios, Leaflet `^1.9.4`
- **Database:** MySQL (lokal) / SQLite (pengujian)
- **Testing:** PHPUnit `^11.5`

---

## Struktur Proyek

```text
app/
├── Http/Controllers/     # Auth, Profile, Jastip, Pesanan, Pembayaran,
│                         # DashboardJastip, TemplateJastip, Rating, LokasiPengantaran
├── Models/               # 14 model Eloquent (User, PostinganJastip, Pesanan, Pembayaran,
│                         # TemplateJastip, ReviewJastiper, Notifikasi, AlamatPengantaran, dll.)
└── Services/             # ProgresPengantaran, GeokodeAlamat, GeokodeLokasi
config/
└── pengantaran.php       # Pengaturan radius GPS, debounce, akurasi, dan geocoding Nominatim
database/
├── migrations/           # Skema tabel lengkap + normalisasi item/lokasi + koordinat alamat
└── seeders/              # NitipRekSeeder (data dummy akun, template, jastip, pesanan, review)
resources/
├── css/                  # app.css (global) & pages/*.css (otomatis ter-build oleh Vite)
├── js/                   # app.js (sinkronisasi, Leaflet map, pelacakan GPS)
└── views/                # Layout mobile 360px, komponen, akun, pesen-jastip, tambah-jastip,
                          # dashboard-jastip, pesanan, chat
routes/
├── web.php               # Entry route + /sinkron
├── uc-fasha.php          # Route UC-01 – UC-04, logout, hapus akun
├── uc-aiman.php          # Route UC-05 – UC-08
├── uc-anggi.php          # Route UC-09 – UC-12 + endpoint lokasi GPS & batal pesanan
├── uc-widda.php          # Route UC-13 – UC-16
└── nitiprek-ui.php       # Route pratinjau/screen UI tambahan
tests/Feature/            # AkunDanTimelineTest, AlurPesananTest, AlurJastipWiddaTest, PengantaranGpsTest
```

---

## Prasyarat

- PHP `>= 8.2` (disarankan ekstensi `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, dan `gd` untuk test upload gambar)
- Composer
- Node.js & npm
- MySQL / MariaDB (atau SQLite)

---

## Cara Menjalankan Secara Lokal

1. **Clone repository dan masuk ke folder proyek**
   ```bash
   git clone <url-repository>
   cd NitipRek-baru
   ```

2. **Install dependency PHP dan Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment (`.env`)**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di `.env` (contoh untuk MySQL):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nitiprek_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migrasi, seeder, dan symbolic link storage**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```
   > **Catatan foto tempat:** file gambar di `storage/app/public/` tidak ikut ter-commit ke Git. Jika ingin menampilkan foto tempat pada data dummy seeder, salin gambar ke `storage/app/public/jastip/` (`kantin-pusat.png`, `minimarket-malam.png`, `kafe-kopi-roti.png`, `tempat-fotokopi.png`).

5. **Build aset frontend dan jalankan server**
   ```bash
   npm run build
   php artisan serve
   ```
   Atau jalankan semua proses pengembangan sekaligus (*server, queue, logs, vite*):
   ```bash
   composer run dev
   ```

Aplikasi dapat diakses di `http://127.0.0.1:8000` (atau `http://localhost:8000`).

---

## Akun Dummy (Seeder)

Semua akun dari `NitipRekSeeder` menggunakan password yang sama: **`password`**

| Username | Nama | Email | Peran Utama di Data Dummy |
| --- | --- | --- | --- |
| `rina` | Rina Maharani | `rina@nitiprek.test` | Jastiper (punya postingan & template) |
| `dimas` | Dimas Prasetyo | `dimas@nitiprek.test` | Jastiper (punya postingan & template) |
| `salsa` | Salsa Nabila | `salsa@nitiprek.test` | Jastiper |
| `budi` | Budi Santoso | `budi@nitiprek.test` | Pembeli |
| `citra` | Citra Lestari | `citra@nitiprek.test` | Pembeli |
| `eko` | Eko Wijaya | `eko@nitiprek.test` | Pembeli |

---

## Konfigurasi Pengantaran GPS (Opsional)

Parameter pelacakan GPS dapat disesuaikan melalui `.env` (nilai default ada di `config/pengantaran.php`):

```env
GPS_RADIUS_DIANTAR=1000
GPS_RADIUS_SELESAI=50
GPS_RADIUS_LOKASI=150
GPS_SAMPLE_SELESAI=3
GPS_JENDELA_SELESAI_DETIK=10
GPS_ACCURACY_MAKS=100
GPS_GEOKODE_AKTIF=true
```

---

## Pengujian

Jalankan seluruh *automated test* dengan:

```bash
php artisan test
```

Atau per suite fitur:
```bash
php artisan test tests/Feature/AkunDanTimelineTest.php
php artisan test tests/Feature/AlurPesananTest.php
php artisan test tests/Feature/AlurJastipWiddaTest.php
php artisan test tests/Feature/PengantaranGpsTest.php
```

> Pastikan ekstensi PHP `gd` aktif di `php.ini` agar pengujian upload gambar palsu (`UploadedFile::fake()->image()`) pada `AlurPesananTest` dapat berjalan.
