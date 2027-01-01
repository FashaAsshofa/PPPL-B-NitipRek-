<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder data dummy NitipRek.
 * Memakai DB::table() supaya tidak bergantung pada nama Model / $table.
 * Urutan insert mengikuti foreign key:
 * users -> alamat -> template -> postingan -> pesanan -> pembayaran/notifikasi/review
 */
class NitipRekSeeder extends Seeder
{
    public function run(): void
    {
        // Cegah seed dobel (email unik akan bentrok kalau dijalankan dua kali)
        if (DB::table('users')->where('email', 'rina@nitiprek.test')->exists()) {
            $this->command?->warn('Data dummy NitipRek sudah ada, seeder dilewati.');
            return;
        }

        $now = now();
        $password = Hash::make('password'); // semua akun dummy: password

        // ---------------------------------------------------------------
        // 1. USERS (3 jastiper + 3 pembeli)
        // ---------------------------------------------------------------
        $userData = [
            'rina'  => 'Rina Maharani',
            'dimas' => 'Dimas Prasetyo',
            'salsa' => 'Salsa Nabila',
            'budi'  => 'Budi Santoso',
            'citra' => 'Citra Lestari',
            'eko'   => 'Eko Wijaya',
        ];

        $users = [];
        foreach ($userData as $username => $name) {
            $avatar = "images/avatars/{$username}.png";
            $users[$username] = DB::table('users')->insertGetId([
                'name'              => $name,
                'username'          => $username,
                'email'             => "{$username}@nitiprek.test",
                'foto_profil'       => is_file(public_path($avatar)) ? $avatar : null,
                'email_verified_at' => $now,
                'password'          => $password,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);
        }

        // ---------------------------------------------------------------
        // 2. ALAMAT PENGANTARAN (milik pembeli)
        // ---------------------------------------------------------------
        $alamat = [];
        foreach (['budi', 'citra', 'eko'] as $i => $u) {
            $alamat[$u] = DB::table('alamat_pengantaran')->insertGetId([
                'user_id'       => $users[$u],
                'label'         => 'Asrama',
                'penerima'      => $userData[$u],
                'detail_alamat' => 'Asrama Blok ' . chr(65 + $i) . ', Kamar ' . (101 + $i),
                'created_at'    => $p['created_at'] ?? $now,
                'updated_at'    => $p['created_at'] ?? $now,
            ]);
        }
        DB::table('alamat_pengantaran')->insert([
            'user_id'       => $users['budi'],
            'label'         => 'Kampus',
            'penerima'      => $userData['budi'],
            'detail_alamat' => 'Gerbang utama kampus, titik temu dekat pos satpam',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        // ---------------------------------------------------------------
        // 3. TEMPLATE JASTIP (+ item & lokasi template)
        // ---------------------------------------------------------------
        $templates = [
            [
                'user'      => 'rina',
                'judul'     => 'Jastip Kantin Pagi',
                'deskripsi' => 'Template jastip sarapan dari kantin.',
                'ongkir'    => 3000,
                'batas'     => '07:00:00',
                'tag'       => 'makanan',
                'lokasi'    => ['Kantin Pusat', 'Kantin Teknik'],
                'items'     => [['Nasi Kuning', 10000], ['Es Teh Manis', 4000]],
            ],
            [
                'user'      => 'dimas',
                'judul'     => 'Jastip Minimarket Malam',
                'deskripsi' => 'Template jastip kebutuhan malam dari minimarket.',
                'ongkir'    => 5000,
                'batas'     => '21:00:00',
                'tag'       => 'minimarket',
                'lokasi'    => ['Minimarket Dekat Kampus'],
                'items'     => [['Mie Instan Goreng', 3500], ['Air Mineral 600ml', 4000], ['Susu Kotak', 7000]],
            ],
        ];

        foreach ($templates as $t) {
            $templateId = DB::table('template_jastip')->insertGetId([
                'user_id'     => $users[$t['user']],
                'judul'       => $t['judul'],
                'deskripsi'   => $t['deskripsi'],
                'ongkir'      => $t['ongkir'],
                'foto'        => null,
                'batas_waktu' => $t['batas'],
                'tag'         => $t['tag'],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);

            foreach ($t['lokasi'] as $lokasi) {
                DB::table('lokasi_template_jastip')->insert([
                    'template_jastip_id' => $templateId,
                    'nama_lokasi'        => $lokasi,
                ]);
            }
            foreach ($t['items'] as [$nama, $harga]) {
                DB::table('item_template_jastip')->insert([
                    'template_jastip_id' => $templateId,
                    'nama_item'          => $nama,
                    'harga'              => $harga,
                ]);
            }
        }

        // ---------------------------------------------------------------
        // 4. POSTINGAN JASTIP (+ lokasi, item, metode pembayaran)
        // ---------------------------------------------------------------
        $posts = [
            'rina1' => [
                'user'       => 'rina',
                'judul'      => 'Jastip Kantin Pusat Siang Ini',
                'deskripsi'  => 'Berangkat jam 11.30, antar ke asrama sebelum jam 13.00.',
                'foto'       => 'jastip/kantin-pusat.png',
                'created_at' => $now->copy()->subMinutes(30),
                'deadline'   => $now->copy()->addDay(),
                'biaya'      => 3000,
                'status'     => 'buka',
                'tag'        => 'makanan',
                'lokasi'     => ['Kantin Pusat', 'Kantin Teknik'],
                'items'      => [['Nasi Ayam Geprek', 15000, 20], ['Es Teh Manis', 4000, 30], ['Nasi Telur Dadar', 9000, 15]],
            ],
            'dimas1' => [
                'user'       => 'dimas',
                'judul'      => 'Jastip Minimarket Malam',
                'deskripsi'  => 'Belanja kebutuhan malam, diantar maksimal jam 22.00.',
                'foto'       => 'jastip/minimarket-malam.png',
                'created_at' => $now->copy()->subHours(2),
                'deadline'   => $now->copy()->addDays(2),
                'biaya'      => 5000,
                'status'     => 'buka',
                'tag'        => 'minimarket',
                'lokasi'     => ['Minimarket Dekat Kampus'],
                'items'      => [['Mie Instan Goreng', 3500, 40], ['Air Mineral 600ml', 4000, 40], ['Susu Kotak Coklat', 7000, 15]],
            ],
            'salsa1' => [
                'user'       => 'salsa',
                'judul'      => 'Jastip Kopi dan Roti',
                'deskripsi'  => 'Titip kopi kekinian dan roti bakar, bisa request level gula.',
                'foto'       => 'jastip/kafe-kopi-roti.png',
                'created_at' => $now->copy()->subHours(5),
                'deadline'   => $now->copy()->addDays(3),
                'biaya'      => 4000,
                'status'     => 'buka',
                'tag'        => 'minuman',
                'lokasi'     => ['Kedai Kopi Seberang Kampus'],
                'items'      => [['Kopi Susu Gula Aren', 18000, 10], ['Roti Bakar Coklat', 12000, 8]],
            ],
            'rina2' => [
                'user'       => 'rina',
                'judul'      => 'Jastip Fotokopi dan ATK (Sudah Tutup)',
                'deskripsi'  => 'Jastip fotokopi dan alat tulis. Periode ini sudah ditutup.',
                'foto'       => 'jastip/tempat-fotokopi.png',
                'created_at' => $now->copy()->subWeeks(3),
                'deadline'   => $now->copy()->subDay(),
                'biaya'      => 2000,
                'status'     => 'tutup',
                'tag'        => 'atk',
                'lokasi'     => ['Fotokopi Gerbang Barat'],
                'items'      => [['Fotokopi per Lembar', 300, 100], ['Pulpen Hitam', 3000, 25]],
            ],
        ];

        $postInfo = [];
        foreach ($posts as $key => $p) {
            $postId = DB::table('postingan_jastip')->insertGetId([
                'user_id'       => $users[$p['user']],
                'judul'         => $p['judul'],
                'deskripsi'     => $p['deskripsi'],
                'foto'          => $p['foto'] ?? null,
                'deadline'      => $p['deadline'],
                'biaya_jasa'    => $p['biaya'],
                'status_jastip' => $p['status'],
                'tag'           => $p['tag'],
                'created_at'    => $p['created_at'] ?? $now,
                'updated_at'    => $p['created_at'] ?? $now,
            ]);

            foreach ($p['lokasi'] as $lokasi) {
                DB::table('lokasi_postingan_jastip')->insert([
                    'postingan_jastip_id' => $postId,
                    'nama_lokasi'         => $lokasi,
                ]);
            }

            $items = [];
            foreach ($p['items'] as [$nama, $harga, $stok]) {
                $items[] = [
                    'id'    => DB::table('item_jastip')->insertGetId([
                        'postingan_jastip_id' => $postId,
                        'nama_item'           => $nama,
                        'harga'               => $harga,
                        'stok'                => $stok,
                        'created_at'          => $now,
                        'updated_at'          => $now,
                    ]),
                    'harga' => $harga,
                ];
            }

            // Dua metode bayar per postingan: transfer & QRIS
            $metode = [];
            $metode[] = DB::table('metode_pembayaran')->insertGetId([
                'postingan_jastip_id' => $postId,
                'nama_penerima'       => $userData[$p['user']],
                'jenis'               => 'transfer',
                'nomor_rekening'      => 'BANK DUMMY - 1234567890',
                'gambar_qris'         => null,
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);
            $metode[] = DB::table('metode_pembayaran')->insertGetId([
                'postingan_jastip_id' => $postId,
                'nama_penerima'       => $userData[$p['user']],
                'jenis'               => 'qris',
                'nomor_rekening'      => null,
                'gambar_qris'         => null,
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);

            $postInfo[$key] = [
                'id'       => $postId,
                'jastiper' => $p['user'],
                'biaya'    => $p['biaya'],
                'items'    => $items,
                'metode'   => $metode,
            ];
        }

        // ---------------------------------------------------------------
        // 5. PESANAN (+ item pesanan, pembayaran, notifikasi, review)
        //    item: [index item di postingan, jumlah, catatan]
        //    bayar: status_verifikasi, atau null kalau belum bayar
        // ---------------------------------------------------------------
        $orders = [
            [
                'buyer'  => 'budi',
                'post'   => 'rina1',
                'status' => 'selesai',
                'items'  => [[0, 2, 'Tanpa sambal'], [1, 2, null]],
                'bayar'  => 'terverifikasi',
                'rating' => 5,
            ],
            [
                'buyer'  => 'citra',
                'post'   => 'rina1',
                'status' => 'diproses',
                'items'  => [[0, 1, null]],
                'bayar'  => 'terverifikasi',
                'rating' => null,
            ],
            [
                'buyer'  => 'eko',
                'post'   => 'dimas1',
                'status' => 'menunggu',
                'items'  => [[0, 5, null], [1, 2, 'Yang dingin']],
                'bayar'  => 'menunggu',
                'rating' => null,
            ],
            [
                'buyer'  => 'budi',
                'post'   => 'dimas1',
                'status' => 'selesai',
                'items'  => [[2, 3, null]],
                'bayar'  => 'terverifikasi',
                'rating' => 4,
            ],
            [
                'buyer'  => 'citra',
                'post'   => 'salsa1',
                'status' => 'menunggu',
                'items'  => [[0, 1, 'Less sugar']],
                'bayar'  => null,
                'rating' => null,
            ],
            [
                'buyer'  => 'eko',
                'post'   => 'salsa1',
                'status' => 'selesai',
                'items'  => [[1, 1, null]],
                'bayar'  => 'terverifikasi',
                'rating' => 5,
            ],
        ];

        foreach ($orders as $o) {
            $info = $postInfo[$o['post']];

            // Hitung subtotal tiap item dan total (item + biaya jasa)
            $total = $info['biaya'];
            $rows = [];
            foreach ($o['items'] as [$idx, $jumlah, $catatan]) {
                $subtotal = $info['items'][$idx]['harga'] * $jumlah;
                $total += $subtotal;
                $rows[] = [
                    'item_jastip_id' => $info['items'][$idx]['id'],
                    'jumlah'         => $jumlah,
                    'catatan'        => $catatan,
                    'subtotal'       => $subtotal,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];
            }

            $pesananId = DB::table('pesanan')->insertGetId([
                'user_id'               => $users[$o['buyer']],
                'postingan_jastip_id'   => $info['id'],
                'alamat_pengantaran_id' => $alamat[$o['buyer']],
                'status'                => $o['status'],
                'total_bayar'           => $total,
                'tgl_pesan'             => $now,
                'created_at'            => $now,
                'updated_at'            => $now,
            ]);

            foreach ($rows as &$row) {
                $row['pesanan_id'] = $pesananId;
            }
            unset($row);
            DB::table('item_pesanan')->insert($rows);

            if ($o['bayar'] !== null) {
                DB::table('pembayaran')->insert([
                    'pesanan_id'           => $pesananId,
                    'metode_pembayaran_id' => $info['metode'][0],
                    'nominal'              => $total,
                    'bukti_bayar'          => null,
                    'status_verifikasi'    => $o['bayar'],
                    'tgl_bayar'            => $now,
                    'created_at'           => $now,
                    'updated_at'           => $now,
                ]);
            }

            // Notifikasi untuk jastiper (pesanan baru) dan pembeli (status pesanan)
            DB::table('notifikasi')->insert([
                [
                    'user_id'    => $users[$info['jastiper']],
                    'pesanan_id' => $pesananId,
                    'judul'      => 'Pesanan Baru',
                    'pesan'      => $userData[$o['buyer']] . ' memesan di postingan kamu.',
                    'tipe'       => 'pesanan_baru',
                    'is_read'    => $o['status'] === 'selesai' ? 1 : 0,
                    'created_at' => $now,
                ],
                [
                    'user_id'    => $users[$o['buyer']],
                    'pesanan_id' => $pesananId,
                    'judul'      => 'Status Pesanan',
                    'pesan'      => 'Status pesananmu saat ini: ' . $o['status'] . '.',
                    'tipe'       => 'status_pesanan',
                    'is_read'    => 0,
                    'created_at' => $now,
                ],
            ]);

            // Review hanya untuk pesanan selesai (pesanan_id unik di review_jastiper)
            if ($o['status'] === 'selesai' && $o['rating'] !== null) {
                DB::table('review_jastiper')->insert([
                    'pesanan_id'  => $pesananId,
                    'jastiper_id' => $users[$info['jastiper']],
                    'rating'      => $o['rating'],
                    'tgl_review'  => $now,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }
    }
}
