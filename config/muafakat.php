<?php

// Maklumat organisasi. Nilai sulit/berubah (WhatsApp, emel, alamat) boleh diisi melalui .env.
return [
    'nama' => 'Muafakat Care',
    'nama_pertubuhan' => 'Pertubuhan Kebajikan Muafakat Bakri',
    'no_ppm' => 'PPM-002-10-13032020',
    'tagline' => 'Care That Unites Communities',
    'pengenalan' => 'Muafakat Care ialah program Pertubuhan Kebajikan Muafakat Bakri (PPM-002-10-13032020), sebuah NGO kebajikan di Bakri, Muar, Johor.',
    // Sumber: dokumen strategi jenama (asas DESIGN v2).
    'misi' => [
        'Membantu kebajikan masyarakat melalui bantuan makanan, kesihatan, pendidikan agama, bantuan kecemasan dan sokongan komuniti.',
        'Menjadi gerakan kebajikan komuniti yang dipercayai, konsisten dan dekat dengan mereka yang memerlukan.',
    ],
    // Sumber: laman web lama pertubuhan (Canva, 2025).
    'pasukan' => [
        'Sukri Basir' => 'Pengerusi',
        'Ts. Mahmod' => 'Timbalan Pengerusi',
        'Firdaus Shahir' => 'Setiausaha',
        'Normala Ali' => 'Bendahari',
        'Mohmad Anuar' => 'Ahli Jawatankuasa',
        'Norzathy Nazar' => 'Ahli Jawatankuasa',
        'Amirul Kahar' => 'Ahli Jawatankuasa',
        'Ibrahim Pairan' => 'Ahli Jawatankuasa',
    ],
    // Titik fokus gambar bila dipotong dalam bingkai (object-position). Lalai: tengah.
    'fokus' => [
        'img/foto/puan-seri.jpg' => '50% 18%',
        'img/foto/back-to-school.jpg' => '60% 30%',
        'img/foto/katil-pasang.jpg' => '50% 100%',
        'img/foto/hantar-kotak.jpg' => '50% 15%',
        'img/foto/van-bekalan.jpg' => '50% 10%',
        'img/foto/hantar-pintu.jpg' => '50% 20%',
        'img/foto/pek-bantuan.jpg' => '50% 40%',
        'img/foto/serahan.jpg' => '50% 30%',
    ],
    'kawasan' => 'Bakri dan Muar, Johor',
    'alamat' => env('MC_ALAMAT', 'JBB 29, Kampung Jeram Masjid, 84000 Muar, Johor'),
    'whatsapp' => env('MC_WHATSAPP', '601112240882'),   // format 60XXXXXXXXX
    'emel' => env('MC_EMEL', 'muafakatbakri@gmail.com'),

    // Pemantauan carian. Kosong = tiada tag dipaparkan.
    // GA4: Measurement ID (G-XXXXXXXXXX) dari analytics.google.com.
    // Search Console / Bing: hanya nilai content="..." dari tag meta pengesahan
    // (tidak perlu jika domain disahkan melalui rekod DNS).
    'ga4_id' => env('MC_GA4_ID'),
    'google_site_verification' => env('MC_GOOGLE_SITE_VERIFICATION'),
    'bing_site_verification' => env('MC_BING_SITE_VERIFICATION'),
    // Akaun rasmi (boleh ditindih melalui .env; nilai kosong = sembunyi).
    'sosial' => array_filter([
        'Facebook' => env('MC_FACEBOOK', 'https://www.facebook.com/muafakatcare'),
        'Instagram' => env('MC_INSTAGRAM', 'https://www.instagram.com/ngomuafakatcare'),
        'TikTok' => env('MC_TIKTOK', 'https://www.tiktok.com/@muafakatcare'),
        'Telegram' => env('MC_TELEGRAM', 'https://t.me/muafakatcare'),
    ]),
    'bank' => [
        'nama' => 'Maybank Islamic',
        'no_akaun' => '5510 4353 5257',
        'pemegang' => 'Pertubuhan Kebajikan Muafakat Bakri',
    ],
    // Meta SEO halaman program (title tanpa akhiran " | Muafakat Care", description ≤ 155 aksara).
    // Tiada 'tajuk' = guna nama program; tiada 'deskripsi' = guna tldr. Sumber: draf SEO derma & sedekah, 30 Nov 2026.
    'seo_program' => [
        'foodbank' => [
            'tajuk' => 'Derma Bantuan Makanan Bulanan',
            'deskripsi' => 'Sumbang pek makanan asas RM50 untuk keluarga memerlukan di Bakri dan Muar setiap bulan. Derma terus melalui BCL atau DuitNow.',
        ],
        'sedekah-subuh' => [
            'deskripsi' => 'Sedekah Subuh dan Infak Jumaat serendah RM1. Sedekah harian anda dikumpul untuk program kebajikan Muafakat Care di Muar.',
        ],
        'wakaf-katil' => [
            'deskripsi' => 'Derma atau wakaf katil hospital untuk pesakit terlantar di rumah. Dipinjamkan tanpa caj, dipulangkan untuk pesakit seterusnya.',
        ],
        'bantuan' => [
            'deskripsi' => 'Derma kecemasan untuk keluarga terjejas musibah, sakit atau banjir di Bakri dan Muar. Setiap sumbangan disalurkan terus.',
        ],
    ],
    // Kemajuan langsung dari BCL bagi kempen ber-lot: terkumpul = (stok_awal - stok BCL) x harga.
    // stok_awal mesti sama dengan stok asal produk di BCL (sasaran / harga).
    'kemajuan_bcl' => [
        'back-to-school-2027' => ['stok_awal' => 250, 'harga' => 40],
    ],
    'pautan_infak_utama' => 'https://pertubuhankebajikanmuafakatbakri.bcl.my/form/infak-foodbank',
];
