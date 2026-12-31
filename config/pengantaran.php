<?php
/*
 * Tambahan untuk UC-10 (Anggi - Melihat Status Pesanan): konfigurasi fitur GPS pengantaran otomatis.
 * Dibuat untuk memusatkan ambang batas yang dipakai ProgresPengantaran dan service
 * geocode: radius diantar (1000 m), radius selesai (50 m), radius lokasi jastip (150 m),
 * jumlah sampel selesai (3) dalam jendela 10 detik, batas accuracy GPS (100 m), serta
 * pengaturan geocode Nominatim (aktif, url, user agent). Semua nilai dapat dioverride
 * lewat variabel env berawalan GPS_.
 */
return [
    // Radius (meter) untuk transisi otomatis berdasarkan jarak Haversine ke titik tujuan.
    'radius_diantar' => (int) env('GPS_RADIUS_DIANTAR', 1000),
    'radius_selesai' => (int) env('GPS_RADIUS_SELESAI', 50),
    // Radius (meter) dari lokasi jastip untuk menandai tahap "Jastiper berada di lokasi".
    'radius_lokasi' => (int) env('GPS_RADIUS_LOKASI', 150),

    // Debounce selesai: beberapa sampel berturut-turut dalam jendela waktu tertentu.
    'sample_selesai' => (int) env('GPS_SAMPLE_SELESAI', 3),
    'jendela_selesai_detik' => (int) env('GPS_JENDELA_SELESAI_DETIK', 10),

    // Sampel GPS dengan accuracy lebih besar dari ini ditolak (meter).
    'accuracy_maks' => (int) env('GPS_ACCURACY_MAKS', 100),

    'geokode' => [
        'aktif' => (bool) env('GPS_GEOKODE_AKTIF', true),
        'url' => 'https://nominatim.openstreetmap.org/search',
        'user_agent' => env('GPS_GEOKODE_USER_AGENT', 'NitipRek/1.0 (pengantaran GPS)'),
    ],
];
