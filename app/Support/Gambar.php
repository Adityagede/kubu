<?php

namespace App\Support;

/**
 * Alamat foto lewat website sendiri (/gambar/{lebar}/{kode}) supaya foto besar dari CDN GuestPro dikirim versi kecil
 * (maks 1600 px, JPEG ~78) oleh GambarController. Hanya host CDN GuestPro; alamat lain dikembalikan apa adanya.
 * Dipakai di template: {{ \App\Support\Gambar::url($data['image']) }}
 */
class Gambar
{
    const LEBAR = [480, 800, 1200, 1600, 2000];
    const LEBAR_WEBP = [96, 240, 480, 640, 800, 1200, 1600];   // /gambar/{lebar}/{kode}.webp

    public static function hostDiizinkan($host)
    {
        $host = strtolower((string) $host);
        $daftar = array_filter(array_map('trim', explode(',', (string) config('guestpro.gambar_hosts'))));
        return in_array($host, $daftar, true);
    }

    public static function url($asli, $lebar = 1600)
    {
        if (!is_string($asli) || $asli === '') return '';
        $u = parse_url(trim($asli));
        if (empty($u['scheme']) || strtolower($u['scheme']) !== 'https' || empty($u['host']) || !self::hostDiizinkan($u['host'])) return $asli;
        if (preg_match('/\.(svg|gif)$/i', isset($u['path']) ? $u['path'] : '')) return $asli;   // vektor/animasi: biarkan
        if (!in_array((int) $lebar, self::LEBAR, true)) $lebar = 1600;
        return url('/gambar/' . (int) $lebar . '/' . rtrim(strtr(base64_encode(trim($asli)), '+/', '-_'), '='));
    }

    /**
     * Versi WebP: /gambar/{lebar}/{kode}.webp. Akhiran .webp membuat alamat ini bisa di-cache Cloudflare tanpa aturan khusus.
     * Alamat di luar CDN GuestPro, SVG dan GIF dikembalikan apa adanya.
     */
    public static function webp($asli, $lebar = 1600)
    {
        $url = self::url($asli);
        if ($url === '' || $url === $asli) return $url;
        $kode = basename($url);
        if (strlen($kode) > 240) return $url;   // batas panjang nama file Apache (255)
        if (!in_array((int) $lebar, self::LEBAR_WEBP, true)) $lebar = 1600;
        return url('/gambar/' . (int) $lebar . '/' . $kode . '.webp');
    }

    /** Isi srcset: browser memilih lebar yang pas dengan layarnya. Kosong bila foto tidak bisa dikecilkan. */
    public static function srcset($asli, array $lebar = [480, 800, 1200, 1600])
    {
        $hasil = [];
        foreach ($lebar as $l) {
            $u = self::webp($asli, $l);
            if ($u === $asli || substr($u, -5) !== '.webp') return '';
            $hasil[] = $u . ' ' . (int) $l . 'w';
        }
        return implode(', ', $hasil);
    }

    /** [lebar, tinggi] foto asli kalau sudah pernah dibaca GambarController, selain itu perkiraan 3:2. */
    public static function ukuran($asli)
    {
        $f = self::fileUkuran($asli);
        if (is_file($f)) {
            $u = json_decode((string) @file_get_contents($f), true);
            if (is_array($u) && count($u) === 2 && $u[0] > 0 && $u[1] > 0) return [(int) $u[0], (int) $u[1]];
        }
        return [1500, 1000];
    }

    public static function fileUkuran($asli)
    {
        return storage_path('app/gambar/' . sha1(trim((string) $asli)) . '.json');
    }

    public static function dekode($kode)
    {
        $s = base64_decode(strtr((string) $kode, '-_', '+/'), true);
        return $s === false ? null : $s;
    }
}
