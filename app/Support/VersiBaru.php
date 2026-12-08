<?php

namespace App\Support;

/**
 * Setelah zip baru dipasang, hapus sekali hasil olahan template (storage/framework/views).
 * Blade hanya membandingkan tanggal file. Kalau zip dibuat SEBELUM hasil olahan di server, Blade mengira template tidak berubah
 * dan tetap menampilkan versi lama. Pengganti "php artisan view:clear" untuk server tanpa SSH.
 * versi-pasang.txt hanya ada di zip pemasangan dan isinya berbeda di setiap zip; tanpa file itu, tidak ada yang dilakukan.
 */
class VersiBaru
{
    public static function periksa()
    {
        $versi = @file_get_contents(base_path('versi-pasang.txt'));
        if ($versi === false || trim($versi) === '') return;
        $versi = trim($versi);

        $penanda = storage_path('framework/versi-terpasang.txt');
        if (is_file($penanda) && trim((string) @file_get_contents($penanda)) === $versi) return;

        foreach (glob(storage_path('framework/views') . '/*.php') ?: [] as $f) {
            @unlink($f);
            if (function_exists('opcache_invalidate')) @opcache_invalidate($f, true);
        }
        @file_put_contents($penanda, $versi, LOCK_EX);
    }
}
