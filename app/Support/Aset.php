<?php

namespace App\Support;

/**
 * Alamat file di public/ dengan ?v=<waktu ubah>: begitu file diganti, browser dan Cloudflare mengambil yang baru
 * tanpa perlu purge cache manual.
 */
class Aset
{
    public static function url($path)
    {
        $f = public_path($path);
        return asset($path) . (is_file($f) ? '?v=' . filemtime($f) : '');
    }
}
