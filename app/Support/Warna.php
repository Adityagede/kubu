<?php

namespace App\Support;

/**
 * Warna tema dari admin dibuat cukup kontras dengan teks putih / latar putih (WCAG AA, minimal 4,5:1).
 * Warna yang sudah cukup gelap tidak diubah; yang terlalu terang digelapkan secukupnya dengan rona yang sama.
 * KONTRAS_OTOMATIS=false di .env mengembalikan warna persis seperti di admin.
 */
class Warna
{
    const TARGET = 4.8;   // sedikit di atas 4,5 supaya tetap lolos di latar abu-abu muda (#f9f9f9)

    public static function kontras($warna)
    {
        if (!config('guestpro.kontras_otomatis')) return $warna;
        if (!is_string($warna) || !preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', trim($warna), $m)) return $warna;
        $hex = strlen($m[1]) === 3 ? preg_replace('/(.)/', '$1$1', $m[1]) : $m[1];
        $rgb = [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
        if (self::rasioPutih($rgb) >= self::TARGET) return $warna;
        for ($f = 0.98; $f > 0; $f -= 0.02) {
            $gelap = [(int) round($rgb[0] * $f), (int) round($rgb[1] * $f), (int) round($rgb[2] * $f)];
            if (self::rasioPutih($gelap) >= self::TARGET) return vsprintf('#%02x%02x%02x', $gelap);
        }
        return $warna;
    }

    private static function rasioPutih(array $rgb)
    {
        $l = [];
        foreach ($rgb as $c) {
            $c /= 255;
            $l[] = $c <= 0.03928 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4);
        }
        return 1.05 / (0.2126 * $l[0] + 0.7152 * $l[1] + 0.0722 * $l[2] + 0.05);
    }
}
