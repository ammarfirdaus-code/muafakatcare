<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Seeder tidak berjalan semasa deploy: tambah 3 soalan lazim (derma, sedekah, infak) ke pemasangan sedia ada.
// Teks sama seperti KandunganAwalSeeder. Sumber: draf SEO derma & sedekah, 30 Nov 2026 (lulus Ammar).
return new class extends Migration
{
    private const SOALAN = [
            ['Apa maksud infak, dan apa beza dengan sedekah dan derma?', 'Infak bermaksud membelanjakan harta di jalan Allah, sama ada wajib (seperti zakat) atau sunat. Sedekah ialah pemberian sunat kepada yang memerlukan, dan boleh juga dalam bentuk bukan wang. Derma ialah istilah umum untuk sumbangan. Di Muafakat Care, ketiga-tiganya disalurkan ke program kebajikan yang sama.', 7],
            ['Infak atau infaq, mana ejaan yang betul?', 'Kedua-duanya digunakan. Kamus Dewan mengeja "infak". "Infaq" ialah transliterasi daripada bahasa Arab.', 8],
            ['Boleh saya bersedekah untuk tujuan tertentu sahaja?', 'Boleh. Tulis nama program dalam rujukan pindahan (contoh "Katil", "Beras", "Foodbank"). Sumbangan tanpa rujukan disalurkan ke dana kebajikan umum.', 9],
    ];

    public function up(): void
    {
        foreach (self::SOALAN as [$soalan, $jawapan, $susunan]) {
            if (DB::table('soalan_lazims')->where('soalan', $soalan)->exists()) {
                continue;
            }
            DB::table('soalan_lazims')->insert([
                'soalan' => $soalan, 'jawapan' => $jawapan, 'susunan' => $susunan,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('soalan_lazims')->whereIn('soalan', array_column(self::SOALAN, 0))->delete();
    }
};
