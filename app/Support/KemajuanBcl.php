<?php

namespace App\Support;

use App\Models\Kempen;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Kemajuan kempen secara langsung daripada BCL. Bagi kempen yang dijual dalam "lot" dengan stok
 * tetap (config muafakat.kemajuan_bcl), jumlah terkumpul = (stok awal - stok tinggal) x harga lot.
 * Stok dibaca dari halaman borang BCL awam dan dicache 30 minit. Angka ini hanya transaksi BCL
 * (FPX/DuitNow); pindahan bank terus tidak termasuk. Jika BCL gagal, nilai `terkumpul` dalam
 * pangkalan data dikekalkan.
 */
class KemajuanBcl
{
    /** Isi `terkumpul` langsung pada satu kempen atau koleksi kempen (dalam memori sahaja). */
    public static function isi(iterable|Kempen|null $kempens): void
    {
        foreach ($kempens instanceof Kempen ? [$kempens] : ($kempens ?? []) as $k) {
            $hidup = self::terkumpul($k);
            if ($hidup !== null && $hidup >= (int) $k->terkumpul) {
                $k->terkumpul = $hidup;
            }
        }
    }

    public static function terkumpul(Kempen $k): ?int
    {
        $tetapan = config('muafakat.kemajuan_bcl')[$k->slug] ?? null;
        if (! $tetapan || ! $k->pautan_bcl || app()->runningUnitTests()) {
            return null;
        }

        $stok = Cache::remember('kemajuan-bcl:'.$k->slug, now()->addMinutes(30), function () use ($k) {
            try {
                $r = Http::timeout(6)->withUserAgent('Mozilla/5.0 (muafakatcare.my)')->get($k->pautan_bcl);

                return $r->successful() ? self::stok($r->body()) : null;
            } catch (\Throwable $e) {
                report($e);

                return null;
            }
        });

        if ($stok === null || $stok > $tetapan['stok_awal']) {
            return null;
        }

        return ($tetapan['stok_awal'] - $stok) * $tetapan['harga'];
    }

    /** Baki stok produk pertama dalam data borang BCL, atau null jika tiada. */
    public static function stok(string $html): ?int
    {
        return preg_match('/"stock":(\d+)/', $html, $m) ? (int) $m[1] : null;
    }
}
