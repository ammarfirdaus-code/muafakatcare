<?php

namespace Tests\Feature;

use App\Models\LaporanImpak;
use App\Models\PermohonanBantuan;
use Database\Seeders\KandunganAwalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(KandunganAwalSeeder::class);
    }

    public function test_semua_halaman_awam_dibuka(): void
    {
        foreach (['/', '/infak', '/impak', '/tentang', '/soalan-lazim', '/laporan', '/mohon-bantuan', '/sukarelawan', '/hubungi', '/privasi', '/program/foodbank', '/program/wakaf-katil', '/sitemap.xml'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_versi_inggeris_dibuka_dan_diterjemah(): void
    {
        foreach (['/en', '/en/infak', '/en/impak', '/en/tentang', '/en/soalan-lazim', '/en/laporan', '/en/mohon-bantuan', '/en/sukarelawan', '/en/hubungi', '/en/privasi', '/en/program/foodbank'] as $url) {
            $this->get($url)->assertOk()->assertSee('<html lang="en">', false);
        }

        $this->get('/en')
            ->assertSee('Monthly Foodbank')
            ->assertSee('one basic food pack')
            ->assertSee('OUR MISSION')
            ->assertSee('href="'.url('/en/infak').'"', false)
            ->assertDontSee('MISI KAMI');
        $this->get('/')->assertSee('<html lang="ms">', false)->assertSee('MISI KAMI')->assertSee('hreflang="en"', false);
        $this->get('/en/tentang')->assertSee('since 2020')->assertSee('Chairman');
    }

    public function test_meta_seo_derma_sedekah(): void
    {
        $this->get('/')->assertSee('<title>Muafakat Care: Derma &amp; Sedekah untuk Keluarga di Muar</title>', false)
            ->assertSee('Salurkan derma dan sedekah untuk foodbank');
        $this->get('/infak')->assertSee('<title>Cara Derma, Sedekah &amp; Infak Online | Muafakat Care</title>', false)
            ->assertSee('Derma dan sedekah online kepada Muafakat Care');
        $this->get('/program/foodbank')->assertSee('<title>Derma Bantuan Makanan Bulanan | Muafakat Care</title>', false)
            ->assertSee('Sumbang pek makanan asas RM50')
            ->assertSee('Foodbank Bulanan Muafakat Care mengagihkan'); // lead halaman kekal tldr
        $this->get('/program/sedekah-subuh')->assertSee('<title>Sedekah Subuh &amp; Infak Jumaat | Muafakat Care</title>', false);
        $this->get('/program/wakaf-katil')->assertSee('<title>Wakaf Katil Hospital | Muafakat Care</title>', false);
        $this->get('/program/bantuan')->assertSee('<title>Bantuan Ziarah &amp; Kecemasan | Muafakat Care</title>', false);
        $this->get('/en/infak')->assertSee('<title>How to Donate &amp; Give Online | Muafakat Care</title>', false);

        foreach (config('muafakat.seo_program') as $seo) {
            $this->assertLessThanOrEqual(155, mb_strlen($seo['deskripsi']));
        }

        $this->get('/soalan-lazim')->assertSee('Infak atau infaq, mana ejaan yang betul?')
            ->assertSee('Boleh saya bersedekah untuk tujuan tertentu sahaja?');
        $this->get('/en/soalan-lazim')->assertSee('Infak or infaq, which spelling is correct?');
    }

    public function test_kad_twitter_dipapar(): void
    {
        $this->get('/')->assertSee('<meta name="twitter:card" content="summary">', false)
            ->assertSee('<meta name="twitter:title" content="Muafakat Care: Derma &amp; Sedekah untuk Keluarga di Muar">', false)
            ->assertSee('name="twitter:image"', false);
        $this->get('/en/infak')->assertSee('<meta name="twitter:card" content="summary">', false);
        $this->get('/infak/foodbank')->assertOk()->assertSee('name="twitter:card"', false)
            ->assertSee('name="twitter:image"', false);
    }

    public function test_borang_inggeris_kekal_dalam_bahasa_inggeris(): void
    {
        $this->post('/en/mohon-bantuan', [
            'nama' => 'Test', 'telefon' => '012-3456789', 'kawasan' => 'Bakri',
            'jenis' => 'Foodbank', 'setuju' => '1',
        ])->assertRedirect('/en/terima-kasih');
    }

    public function test_halaman_ebook_papar_semua_ebook_dan_fail_wujud(): void
    {
        $this->assertCount(11, config('ebook'));
        $r = $this->get('/ebook-percuma')->assertOk();
        foreach (config('ebook') as $e) {
            $r->assertSee($e['tajuk']);
            $this->assertFileExists(public_path('ebook/'.$e['slug'].'.pdf'));
            $this->assertFileExists(public_path('img/ebook/'.$e['slug'].'.jpg'));
        }
        $this->get('/en/ebook-percuma')->assertOk()->assertSee('Download eBook');
    }

    public function test_pembaca_selak_ebook_papar_semua_halaman(): void
    {
        foreach (config('ebook') as $e) {
            $dir = public_path('img/ebook/halaman/'.$e['slug']);
            $this->assertCount($e['hal'], glob($dir.'/*.webp'), $e['slug']);
            $this->assertFileExists($dir.'/'.$e['hal'].'.webp');
        }
        $e = config('ebook')[0];
        $this->get('/ebook-percuma')->assertSee('/ebook-percuma/'.$e['slug'])->assertSee('Baca Sekarang');
        $this->get('/ebook-percuma/'.$e['slug'])->assertOk()
            ->assertSee($e['tajuk'])
            ->assertSee('img/ebook/halaman/'.$e['slug'].'/'.$e['hal'].'.webp')
            ->assertSee('ebook/'.$e['slug'].'.pdf')
            ->assertSee('js/page-flip.js');
        $this->get('/en/ebook-percuma/'.$e['slug'])->assertOk()->assertSee('All eBooks')->assertSee('Next page');
        $this->get('/ebook-percuma/tiada-ebook-ini')->assertNotFound();
    }

    public function test_halaman_infak_kempen_papar_landing_bcl_di_domain_sendiri(): void
    {
        // Landing disalin daripada BCL (salinan dalam resources/landing semasa ujian).
        $this->get('/infak/foodbank')->assertOk()->assertSee('embed/form/infak-foodbank', false);
        $this->get('/infak/bantu-puan-seri')->assertOk()->assertSee('Suaminya jaga sorang-sorang')->assertSee('embed/form/bantu-puan-seri', false);
        $this->get('/en/infak/wakaf-katil')->assertOk();
        $this->get('/infak/tiada-kempen')->assertNotFound();

        // Tiada salinan landing: halaman borang benam biasa.
        \App\Models\Kempen::where('slug', 'infak-jumaat')->update(['pautan_bcl' => 'https://contoh.bcl.my/form/tiada-salinan']);
        $this->get('/infak/infak-jumaat')->assertOk()
            ->assertSee('data-url="https://contoh.bcl.my/embed/form/tiada-salinan"', false)
            ->assertSee('Borang infak');

        \App\Models\Kempen::where('slug', 'wakaf-katil')->update(['pautan_bcl' => null]);
        $this->get('/infak/wakaf-katil')->assertNotFound();
        \App\Models\Kempen::where('slug', 'infak-subuh')->update(['pautan_bcl' => 'https://contoh.com/form/x']);
        $this->get('/infak/infak-subuh')->assertNotFound();
    }

    public function test_petik_landing_daripada_halaman_bcl(): void
    {
        $html = '<html><body><main><div class="e"><div id="content-container"><div id="mc"><p>'.str_repeat('isi ', 200).'</p><div id="bcl-payment-form"></div></div></div></div></main></body></html>';
        $isi = \App\Support\LandingBcl::petik($html);
        $this->assertStringStartsWith('<div id="mc">', $isi);
        $this->assertSame(substr_count($isi, '<div'), substr_count($isi, '</div>'));
        $this->assertNull(\App\Support\LandingBcl::petik('<html>tiada</html>'));
        $this->assertStringContainsString('#pop{display:none', \App\Support\LandingBcl::tapis('<div id="pop"><span id="pop-name">X</span></div>'));
        $this->get('/infak/foodbank')->assertSee('#pop{display:none!important}', false);
    }

    public function test_laman_utama_papar_kempen_dan_pautan_bcl(): void
    {
        $this->get('/')
            ->assertSee('Foodbank Bulanan')
            ->assertSee('RM50')
            ->assertDontSee('Sertai Sukarelawan')
            ->assertSee('t.me/muafakatcare', false)
            ->assertSee('wa.me/601112240882', false)
            ->assertSee('84000 Muar')
            ->assertSee('href="'.url('/infak/foodbank').'"', false)
            ->assertSee('Bantu Penjagaan Puan Seri')
            ->assertSee('href="'.url('/infak/bantu-puan-seri').'"', false)
            ->assertSee('PPM-002-10-13032020')
            ->assertSee('Pengguna katil hospital aktif')
            ->assertSee('data-kira="15"', false);
    }

    public function test_kempen_tanpa_pautan_tidak_papar_butang_infak(): void
    {
        \App\Models\Kempen::where('slug', 'wakaf-katil')->update(['pautan_bcl' => null]);
        $this->get('/program/wakaf-katil')->assertSee('Pautan infak belum disahkan');
    }

    public function test_laporan_impak_draf_tidak_dipapar(): void
    {
        LaporanImpak::create(['bulan' => '2026-09', 'tajuk' => 'Draf rahsia', 'terbit' => false]);
        $this->get('/impak')->assertDontSee('Draf rahsia');
        $this->get('/impak/2026-09')->assertNotFound();

        LaporanImpak::create(['bulan' => '2026-08', 'tajuk' => 'Agihan Ogos', 'terbit' => true, 'penerima' => 40]);
        $this->get('/impak')->assertSee('Agihan Ogos');
        $this->get('/impak/2026-08')->assertOk()->assertSee('40');
    }

    public function test_laporan_telegram_diterbitkan_dengan_sumber(): void
    {
        $this->seed(\Database\Seeders\LaporanTelegramSeeder::class);
        $this->seed(\Database\Seeders\LaporanTelegramSeeder::class); // selamat diulang
        $this->assertSame(14, LaporanImpak::count());
        $this->get('/impak')->assertSee('Bantuan Palestin: RM50,000 diserahkan kepada Cinta Gaza Malaysia')->assertSee('img/ilustrasi/bantuan-palestin.jpg', false);

        $this->get('/')->assertSee('40 keluarga dibantu')->assertDontSee('Laporan agihan bulanan akan dipaparkan di sini');
        $this->get('/impak/2026-04')->assertOk()->assertSee('t.me/muafakatcare/3068', false);
        $this->get('/en/impak/2025-12')->assertOk()->assertSee('Post-flood relief mission in Perlis')->assertSee('200');
    }

    public function test_borang_mohon_bantuan_disimpan(): void
    {
        $this->post('/mohon-bantuan', [
            'nama' => 'Ujian', 'telefon' => '012-3456789', 'kawasan' => 'Bakri',
            'jenis' => 'Foodbank', 'tanggungan' => 3, 'setuju' => '1',
        ])->assertRedirect('/terima-kasih');

        $this->assertDatabaseHas('permohonan_bantuans', ['nama' => 'Ujian', 'status' => 'baru']);
    }

    public function test_borang_tolak_tanpa_persetujuan_dan_spam(): void
    {
        $this->post('/mohon-bantuan', ['nama' => 'A', 'telefon' => '0123456789', 'kawasan' => 'B', 'jenis' => 'Foodbank'])
            ->assertSessionHasErrors('setuju');
        $this->post('/mohon-bantuan', ['laman_web' => 'spam', 'nama' => 'A'])->assertStatus(422);
        $this->assertSame(0, PermohonanBantuan::count());
    }

    public function test_data_berstruktur_faq_ialah_json_bukan_kod_blade(): void
    {
        foreach (['/soalan-lazim', '/program/foodbank'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('"@type":"FAQPage"', $html, $url);
            $this->assertStringNotContainsString('$__contextArgs', $html, $url);

            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
            foreach ($m[1] as $json) {
                $data = json_decode($json, true);
                $this->assertIsArray($data, $url);
                $this->assertSame('https://schema.org', $data['@context'], $url);
            }
        }
    }

    public function test_tag_pemantauan_hanya_dipapar_bila_diisi(): void
    {
        $this->get('/')->assertDontSee('googletagmanager', false)->assertDontSee('google-site-verification', false);

        config([
            'muafakat.ga4_id' => 'G-TEST12345',
            'muafakat.google_site_verification' => 'abc123',
            'muafakat.bing_site_verification' => 'bing456',
        ]);

        $this->get('/')
            ->assertSee('googletagmanager.com/gtag/js?id=G-TEST12345', false)
            ->assertSee('<meta name="google-site-verification" content="abc123">', false)
            ->assertSee('<meta name="msvalidate.01" content="bing456">', false);
    }
}
