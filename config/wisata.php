<?php

/*
| Pengaturan umum website. Dipanggil dengan config('wisata.nama'), dst.
*/

return [
    // Bulan terakhir harga paket dibandingkan dengan harga pasar (docs/sumber-harga.md).
    'price_checked' => 'Desember 2026',

    'name' => env('APP_NAME', 'Explore EastJava'),
    'tagline' => 'Paket wisata alam Jawa Timur — dari Bromo sampai pulau kecil Madura',

    // Pemesanan paling cepat H-2 dan paling lama 6 bulan ke depan.
    'min_days_before' => 2,
    'max_days_ahead' => 180,

    // Minimal DP dalam persen dari total harga.
    'dp_percent' => 30,

    // Pesanan "pending" tanpa bukti bayar dibatalkan otomatis setelah sekian jam.
    'payment_deadline_hours' => 24,

    'bank' => [
        'name' => 'BCA',
        'number' => '0987654321',
        'holder' => 'Explore EastJava',
    ],

    'phone' => '0812-0000-0000',
    // Nomor WhatsApp format internasional tanpa + (untuk link wa.me). Nomor contoh, ganti dengan nomor asli.
    'whatsapp' => '6281200000000',
    'hours' => [
        'Senin – Jumat' => '08.00 – 20.00 WIB',
        'Sabtu – Minggu' => '08.00 – 17.00 WIB',
        'WhatsApp' => '24 jam',
    ],
    // Kalender musim: [bulan, level 1-3 (3 = terbaik), catatan].
    'seasons' => [
        ['Jan', 1, 'Puncak hujan, jalur Ijen & Semeru sering ditutup'],
        ['Feb', 1, 'Masih sering hujan, air terjun deras'],
        ['Mar', 1, 'Hujan berkurang, Bromo & Kawah Wurung menghijau'],
        ['Apr', 2, 'Peralihan, pagi cenderung cerah'],
        ['Mei', 3, 'Awal kemarau, sunrise Bromo mulai cerah'],
        ['Jun', 3, 'Cerah, laut tenang untuk snorkeling'],
        ['Jul', 3, 'Puncak kemarau & libur sekolah, ramai'],
        ['Agu', 3, 'Langit paling jernih untuk blue fire Ijen'],
        ['Sep', 3, 'Kemarau, savana Baluran kuning keemasan'],
        ['Okt', 2, 'Akhir kemarau, mulai berawan sore hari'],
        ['Nov', 1, 'Awal musim hujan'],
        ['Des', 1, 'Hujan & libur akhir tahun, pesan lebih awal'],
    ],

    'social' => [
        'Instagram' => 'https://instagram.com/',
        'TikTok' => 'https://tiktok.com/',
        'Facebook' => 'https://facebook.com/',
    ],
    'email' => 'halo@exploreeastjava.test',
    'address' => 'Jl. Ahmad Yani, Banyuwangi, Jawa Timur',
];
