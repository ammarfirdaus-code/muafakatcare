<?php

namespace Database\Seeders;

use App\Models\KaunterImpak;
use App\Models\Kempen;
use App\Models\Program;
use App\Models\SoalanLazim;
use Illuminate\Database\Seeder;

/**
 * Kandungan awal website. Angka impak = null sehingga Ammar sahkan (JANGAN reka).
 * Selamat dijalankan berulang kali (updateOrCreate).
 */
class KandunganAwalSeeder extends Seeder
{
    /** Kempen utama: Infak Back To School 2027 (dilancar 3 Dis 2026; 250 murid x RM40 = RM10,000). */
    public const BACK_TO_SCHOOL = [
        'aktif' => true, 'label' => 'Kempen utama', 'tajuk' => 'Infak Back To School 2027',
        'ringkas' => 'RM40 menaja beg sekolah, alat tulis dan bantuan tunai untuk seorang murid dari keluarga asnaf dan B40 di Bakri, Muar. Sekolah buka 4 Januari 2027.',
        'hero_sorotan' => 'RM40', 'hero_ayat' => 'untuk seorang murid asnaf mula sekolah dengan yakin.',
        'gambar' => 'img/foto/back-to-school.jpg',  // agihan BTS 2026; wajah penerima dikaburkan (sama seperti di BCL)
        // Angka sandaran (BCL berjaya setakat 11 Dis 2026, 9:46 pagi: 19 transaksi, 36 lot). Di laman,
        // nilai ini ditindih secara langsung dari stok BCL (lihat config muafakat.kemajuan_bcl).
        'unit' => 'RM', 'sasaran' => 10000, 'terkumpul' => 1440,
        'pautan_bcl' => 'https://pertubuhankebajikanmuafakatbakri.bcl.my/form/back-to-school-2027',
        'susunan' => 0,
    ];

    /** Kempen Infak Jumaat: Bantu Penjagaan Puan Seri (dilancar 26 Nov 2026; sasaran RM5,000). Ditutup Dis 2026. */
    public const PUAN_SERI = [
        'aktif' => false, 'label' => 'Infak Jumaat minggu ini', 'tajuk' => 'Bantu Penjagaan Puan Seri',
        'ringkas' => 'Puan Seri, pesakit kanser tahap 4 di Taman Bakri Jaya, Muar, kini terlantar dan bergantung pada bantuan pernafasan. Suaminya menjaga seorang diri.',
        'hero_sorotan' => 'RM5,000', 'hero_ayat' => 'untuk ringankan kos penjagaan Puan Seri.',
        'gambar' => 'img/foto/puan-seri.jpg',  // gambar sebenar, dengan izin keluarga; aurat ditutup
        'unit' => 'RM', 'sasaran' => 5000, 'terkumpul' => 460,  // BCL berjaya setakat 27 Nov 2026, 4 petang (15 transaksi); belum termasuk pindahan bank
        'pautan_bcl' => 'https://pertubuhankebajikanmuafakatbakri.bcl.my/form/bantu-puan-seri',
        'susunan' => 0,
    ];

    public function run(): void
    {
        Program::updateOrCreate(['slug' => 'foodbank'], [
            'ikon' => '🍚', 'gambar' => 'img/foto/pek-bantuan.jpg', 'nama' => 'Foodbank Bulanan', 'satu_baris' => 'Pek makanan asas setiap bulan untuk asnaf, ibu tunggal, warga emas dan B40.',
            'tldr' => 'Foodbank Bulanan Muafakat Care mengagihkan pek makanan asas kepada keluarga yang memerlukan di Bakri dan Muar, Johor, setiap bulan. Satu pek makanan asas bernilai RM50.',
            'apa_kami_buat' => ['Senarai penerima disemak oleh pasukan sukarelawan setiap bulan.', 'Barang dibeli, dibungkus dan dihantar ke rumah penerima.', 'Setiap agihan direkod dan dikongsi di Papan Impak.'],
            'kos_seunit' => 'RM50 = 1 pek makanan asas', 'isi_pek' => [],
            'faq' => [['s' => 'Berapa kos satu pek foodbank?', 'j' => 'RM50 untuk satu pek makanan asas. Infak ikut kemampuan, RM10 pun diterima.'], ['s' => 'Siapa penerima foodbank?', 'j' => 'Asnaf, ibu tunggal, warga emas dan keluarga B40 di kawasan Bakri dan Muar yang disemak oleh pasukan kami.']], 'susunan' => 0,
        ]);
        Program::updateOrCreate(['slug' => 'wakaf-katil'], [
            'ikon' => '🛏️', 'gambar' => 'img/foto/katil-pasang.jpg', 'nama' => 'Wakaf Katil Hospital', 'satu_baris' => 'Katil hospital untuk pesakit terlantar di rumah, dipinjamkan tanpa caj.',
            'tldr' => 'Program Wakaf Katil Hospital Muafakat Care meminjamkan katil hospital tanpa caj kepada keluarga yang menjaga pesakit terlantar di rumah. Bila tidak digunakan lagi, katil dipulangkan untuk pesakit seterusnya.',
            'apa_kami_buat' => ['Keluarga pesakit memohon melalui WhatsApp atau borang.', 'Pasukan kami hantar dan pasang katil di rumah.', 'Katil dipulangkan bila tidak diperlukan, dan disalurkan kepada pesakit lain.'],
            'kos_seunit' => 'RM50 = 1 slot wakaf', 'isi_pek' => [],
            'faq' => [['s' => 'Ada caj pinjam katil?', 'j' => 'Tiada caj. Katil ini hasil wakaf orang ramai.']], 'susunan' => 1,
        ]);
        Program::updateOrCreate(['slug' => 'sedekah-subuh'], [
            'ikon' => '🌅', 'gambar' => 'img/foto/muat-bekalan.jpg', 'nama' => 'Sedekah Subuh & Infak Jumaat', 'satu_baris' => 'Infak harian dan mingguan kecil yang disalurkan kepada program bulanan.',
            'tldr' => 'Sedekah Subuh dan Infak Jumaat membolehkan sesiapa sahaja menyumbang serendah RM1. Dana dikumpul dan disalurkan kepada program kebajikan Muafakat Care.',
            'apa_kami_buat' => ['Infak dikumpul melalui pautan BCL rasmi.', 'Dana disalurkan kepada program bulanan seperti foodbank dan bantuan kecemasan.'],
            'kos_seunit' => 'Serendah RM1', 'isi_pek' => [],
            'faq' => [], 'susunan' => 2,
        ]);
        Program::updateOrCreate(['slug' => 'bantuan'], [
            'ikon' => '🤝', 'gambar' => 'img/foto/serahan.jpg', 'nama' => 'Bantuan Ziarah & Kecemasan', 'satu_baris' => 'Ziarah, baik pulih rumah dan bantuan segera kepada keluarga terjejas.',
            'tldr' => 'Muafakat Care menziarahi dan membantu keluarga yang terjejas akibat musibah, sakit atau kecemasan di kawasan Bakri dan Muar.',
            'apa_kami_buat' => ['Permohonan diterima melalui borang Mohon Bantuan atau WhatsApp.', 'Pasukan menyemak keperluan sebelum bantuan disalurkan.'],
            'kos_seunit' => null, 'isi_pek' => [],
            'faq' => [], 'susunan' => 3,
        ]);

        Kempen::updateOrCreate(['slug' => 'back-to-school-2027'], self::BACK_TO_SCHOOL + ['program_id' => null]);
        Kempen::updateOrCreate(['slug' => 'bantu-puan-seri'], self::PUAN_SERI + [
            'program_id' => Program::where('slug', 'bantuan')->value('id'),
        ]);
        Kempen::updateOrCreate(['slug' => 'foodbank'], [
            'gambar' => 'img/foto/hantar-kotak.jpg',
            'program_id' => Program::where('slug', 'foodbank')->value('id'),
            'aktif' => true, 'label' => 'Kempen bulan ini', 'tajuk' => 'Foodbank Bulanan',
            'ringkas' => 'Bantu isi dapur keluarga asnaf, ibu tunggal dan warga emas di Bakri & Muar. Pek makanan asas dihantar terus ke rumah penerima.',
            'hero_sorotan' => 'RM50', 'hero_ayat' => '= satu pek makanan asas.',
            'unit' => 'pek', 'sasaran' => null, 'terkumpul' => null,  // sasaran bulanan: isi bila Ammar sahkan
            'pautan_bcl' => 'https://pertubuhankebajikanmuafakatbakri.bcl.my/form/infak-foodbank',
            'susunan' => 1,
        ]);
        Kempen::updateOrCreate(['slug' => 'wakaf-katil'], [
            'gambar' => 'img/foto/katil-pasang.jpg',
            'program_id' => Program::where('slug', 'wakaf-katil')->value('id'),
            'aktif' => true, 'label' => 'Wakaf', 'tajuk' => 'Wakaf Katil Hospital',
            'ringkas' => 'Katil hospital untuk pesakit terlantar di rumah, dipinjamkan tanpa caj dan dipulangkan bila tak diperlukan.',
            'hero_sorotan' => 'Satu katil', 'hero_ayat' => 'untuk pesakit seterusnya.',
            'unit' => 'katil', 'sasaran' => null, 'terkumpul' => null,
            'pautan_bcl' => 'https://pertubuhankebajikanmuafakatbakri.bcl.my/form/katil-hospital-wakaf',
            'susunan' => 2,
        ]);
        Kempen::updateOrCreate(['slug' => 'tabung-banjir'], [
            'gambar' => 'img/foto/banjir-redah.jpg',
            'program_id' => Program::where('slug', 'bantuan')->value('id'),
            'aktif' => true, 'label' => 'Siap siaga', 'tajuk' => 'Tabung Banjir Siap Siaga',
            'ringkas' => 'Pek makanan dan kit kebersihan disediakan lebih awal, kemudian dihantar terus ke lokasi banjir.',
            'hero_sorotan' => 'Siap siaga', 'hero_ayat' => 'sebelum banjir tiba.',
            'unit' => 'RM', 'sasaran' => null, 'terkumpul' => null,
            'pautan_bcl' => 'https://pertubuhankebajikanmuafakatbakri.bcl.my/form/banjir-selangor-pantai-timur',
            'susunan' => 3,
        ]);
        Kempen::updateOrCreate(['slug' => 'infak-subuh'], [
            'gambar' => 'img/foto/van-bekalan.jpg',
            'program_id' => Program::where('slug', 'sedekah-subuh')->value('id'),
            'aktif' => true, 'label' => 'Harian', 'tajuk' => 'Sedekah Subuh',
            'ringkas' => 'Infak kecil setiap pagi, serendah RM1, disalurkan kepada program bulanan.',
            'hero_sorotan' => 'Serendah RM1', 'hero_ayat' => 'mulakan pagi dengan sedekah.',
            'unit' => 'RM', 'sasaran' => null, 'terkumpul' => null,
            'pautan_bcl' => 'https://pertubuhankebajikanmuafakatbakri.bcl.my/form/infak-subuh',
            'susunan' => 4,
        ]);
        Kempen::updateOrCreate(['slug' => 'infak-jumaat'], [
            'gambar' => 'img/foto/hantar-pintu.jpg',
            'program_id' => Program::where('slug', 'sedekah-subuh')->value('id'),
            'aktif' => true, 'label' => 'Mingguan', 'tajuk' => 'Infak Jumaat',
            'ringkas' => 'Sedekah penghulu hari, setiap Jumaat, untuk program kebajikan Muafakat Care.',
            'unit' => 'RM', 'sasaran' => null, 'terkumpul' => null,
            'pautan_bcl' => 'https://pertubuhankebajikanmuafakatbakri.bcl.my/form/infak-jumaat',
            'susunan' => 5,
        ]);

        KaunterImpak::updateOrCreate(['label' => 'Pek foodbank diagihkan'], ['nilai' => null, 'susunan' => 0]);
        KaunterImpak::where('label', 'Katil hospital disalurkan')->delete();
        // Bilangan disahkan Ammar pada 26 Nov 2026. Kemas kini bila bilangan berubah.
        KaunterImpak::updateOrCreate(['label' => 'Pengguna katil hospital aktif'], ['nilai' => 15, 'catatan' => 'Setakat 26 November 2026', 'susunan' => 1]);
        KaunterImpak::updateOrCreate(['label' => 'Keluarga dibantu'], ['nilai' => null, 'susunan' => 2]);
        KaunterImpak::updateOrCreate(['label' => 'Tahun berkhidmat'], ['nilai' => null, 'susunan' => 3]);

        SoalanLazim::updateOrCreate(['soalan' => 'Apa itu Muafakat Care?'], ['jawapan' => 'Muafakat Care ialah program Pertubuhan Kebajikan Muafakat Bakri (PPM-002-10-13032020), sebuah NGO kebajikan di Bakri, Muar, Johor yang menjalankan foodbank bulanan, wakaf katil hospital, sedekah subuh dan bantuan kecemasan.', 'susunan' => 0]);
        SoalanLazim::updateOrCreate(['soalan' => 'Adakah Muafakat Care berdaftar?'], ['jawapan' => 'Ya. Muafakat Care berada di bawah Pertubuhan Kebajikan Muafakat Bakri, berdaftar dengan Jabatan Pendaftaran Pertubuhan Malaysia (ROS), no. PPM-002-10-13032020.', 'susunan' => 1]);
        SoalanLazim::updateOrCreate(['soalan' => 'Kawasan mana yang dibantu?'], ['jawapan' => 'Fokus utama kami ialah kawasan Bakri dan Muar, Johor.', 'susunan' => 2]);
        SoalanLazim::updateOrCreate(['soalan' => 'Berapa kos satu pek foodbank?'], ['jawapan' => 'RM50 untuk satu pek makanan asas. Infak ikut kemampuan, RM10 pun diterima.', 'susunan' => 3]);
        SoalanLazim::updateOrCreate(['soalan' => 'Bagaimana saya tahu infak saya sampai?'], ['jawapan' => 'Setiap agihan direkod dan dilaporkan di Papan Impak, lengkap dengan tarikh, bilangan penerima dan kos.', 'susunan' => 4]);
        SoalanLazim::updateOrCreate(['soalan' => 'Akaun mana yang sah untuk infak?'], ['jawapan' => 'Hanya pautan BCL rasmi dan akaun Maybank Islamic atas nama Pertubuhan Kebajikan Muafakat Bakri. Kami tidak pernah meminta infak ke akaun peribadi.', 'susunan' => 5]);
        SoalanLazim::updateOrCreate(['soalan' => 'Bagaimana nak mohon bantuan?'], ['jawapan' => 'Isi borang di halaman Mohon Bantuan atau hubungi kami melalui WhatsApp. Pasukan kami akan menyemak permohonan anda.', 'susunan' => 6]);
        SoalanLazim::updateOrCreate(['soalan' => 'Apa maksud infak, dan apa beza dengan sedekah dan derma?'], ['jawapan' => 'Infak bermaksud membelanjakan harta di jalan Allah, sama ada wajib (seperti zakat) atau sunat. Sedekah ialah pemberian sunat kepada yang memerlukan, dan boleh juga dalam bentuk bukan wang. Derma ialah istilah umum untuk sumbangan. Di Muafakat Care, ketiga-tiganya disalurkan ke program kebajikan yang sama.', 'susunan' => 7]);
        SoalanLazim::updateOrCreate(['soalan' => 'Infak atau infaq, mana ejaan yang betul?'], ['jawapan' => 'Kedua-duanya digunakan. Kamus Dewan mengeja "infak". "Infaq" ialah transliterasi daripada bahasa Arab.', 'susunan' => 8]);
        SoalanLazim::updateOrCreate(['soalan' => 'Boleh saya bersedekah untuk tujuan tertentu sahaja?'], ['jawapan' => 'Boleh. Tulis nama program dalam rujukan pindahan (contoh "Katil", "Beras", "Foodbank"). Sumbangan tanpa rujukan disalurkan ke dana kebajikan umum.', 'susunan' => 9]);
    }
}
