<?php

namespace App\Http\Controllers;

use App\Support\Gambar;
use GuzzleHttp\Client as GuzzleHttpClient;

/**
 * GET /gambar/{lebar}/{kode}: foto CDN GuestPro dikecilkan (lebar maks {lebar}, JPEG kualitas 78, progresif) dan disimpan
 * di storage/app/gambar. Foto yang sudah kecil dikirim apa adanya. PNG/WebP bertransparansi tetap PNG.
 * Apa pun yang gagal (GD tidak ada, unduh gagal, bukan gambar) -> redirect ke foto asli, jadi foto tidak pernah hilang.
 */
class GambarController extends Controller
{
    const MAKS_UNDUH = 20971520;   // 20 MB
    const SUDAH_KECIL = 307200;    // <= 300 KB dan tidak lebih lebar dari target: kirim apa adanya

    public function show($lebar, $kode)
    {
        $asli = Gambar::dekode($kode);
        $u = $asli ? parse_url($asli) : null;
        if (!$u || empty($u['host']) || strtolower(isset($u['scheme']) ? $u['scheme'] : '') !== 'https' || !Gambar::hostDiizinkan($u['host'])
            || !in_array((int) $lebar, Gambar::LEBAR, true)) {
            return response('Not Found', 404);
        }
        $lebar = (int) $lebar;
        $dir = storage_path('app/gambar');
        $kunci = sha1($asli . '|' . $lebar . '|v1');
        foreach (['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'] as $ext => $mime) {
            $f = $dir . '/' . $kunci . '.' . $ext;
            if (is_file($f)) return $this->kirim(file_get_contents($f), $mime);
        }
        try {
            $res = (new GuzzleHttpClient)->request('GET', $asli, ['timeout' => 20, 'connect_timeout' => 5, 'http_errors' => false]);
            $isi = (string) $res->getBody();
            if ($res->getStatusCode() !== 200 || $isi === '' || strlen($isi) > self::MAKS_UNDUH) return redirect()->away($asli, 302);
            $info = @getimagesizefromstring($isi);
            if (!$info) return redirect()->away($asli, 302);
            list($w, $h) = $info;
            $mime = $info['mime'];
            $hasil = null; $mimeHasil = $mime;
            if (strlen($isi) <= self::SUDAH_KECIL && $w <= $lebar) {
                $hasil = $isi;
            } elseif (function_exists('imagecreatefromstring')) {
                $img = @imagecreatefromstring($isi);
                if ($img) {
                    $nw = min($w, $lebar); $nh = (int) round($h * $nw / max(1, $w));
                    $baru = imagecreatetruecolor($nw, $nh);
                    $alfa = in_array($mime, ['image/png', 'image/webp'], true) && $this->adaTransparan($img, $w, $h);
                    if ($alfa) { imagealphablending($baru, false); imagesavealpha($baru, true); }
                    else imagefill($baru, 0, 0, imagecolorallocate($baru, 255, 255, 255));
                    imagecopyresampled($baru, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
                    ob_start();
                    if ($alfa) { imagepng($baru, null, 9); $mimeHasil = 'image/png'; }
                    else { imageinterlace($baru, 1); imagejpeg($baru, null, 78); $mimeHasil = 'image/jpeg'; }
                    $hasil = ob_get_clean();
                    imagedestroy($img); imagedestroy($baru);
                    if ($hasil === '' || strlen($hasil) >= strlen($isi)) { $hasil = $isi; $mimeHasil = $mime; }
                }
            }
            if ($hasil === null) return redirect()->away($asli, 302);
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            if (isset($ext[$mimeHasil])) {
                if (!is_dir($dir)) @mkdir($dir, 0775, true);
                @file_put_contents($dir . '/' . $kunci . '.' . $ext[$mimeHasil], $hasil, LOCK_EX);
            }
            return $this->kirim($hasil, $mimeHasil);
        } catch (\Exception $e) {
            return redirect()->away($asli, 302);
        }
    }

    /**
     * GET /gambar/{lebar}/{kode}.webp: versi WebP (kualitas 72). Rute ini TANPA session/cookie (lihat RouteServiceProvider),
     * karena Cloudflare tidak menyimpan jawaban yang membawa Set-Cookie.
     * GD tanpa WebP -> JPEG/PNG kecil. Gagal total -> redirect ke foto asli (tidak di-cache).
     */
    public function webp($lebar, $kode)
    {
        $asli = Gambar::dekode($kode);
        $u = $asli ? parse_url($asli) : null;
        if (!$u || empty($u['host']) || strtolower(isset($u['scheme']) ? $u['scheme'] : '') !== 'https' || !Gambar::hostDiizinkan($u['host'])
            || !in_array((int) $lebar, Gambar::LEBAR_WEBP, true)) {
            return response('Not Found', 404)->header('Cache-Control', 'no-store');
        }
        $lebar = (int) $lebar;
        $dir = storage_path('app/gambar');
        $dasar = $dir . '/' . sha1($asli . '|' . $lebar . '|webp1');
        $jenis = ['webp' => 'image/webp', 'jpg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif'];
        foreach ($jenis as $ext => $mime) {
            if (is_file($dasar . '.' . $ext)) return $this->kirim(file_get_contents($dasar . '.' . $ext), $mime, 31536000);
        }
        try {
            $res = (new GuzzleHttpClient)->request('GET', $asli,
                ['timeout' => 20, 'connect_timeout' => 5, 'http_errors' => false, 'allow_redirects' => false]);
            $isi = (string) $res->getBody();
            $info = ($res->getStatusCode() === 200 && $isi !== '' && strlen($isi) <= self::MAKS_UNDUH) ? @getimagesizefromstring($isi) : false;
            $img = ($info && function_exists('imagecreatefromstring')) ? @imagecreatefromstring($isi) : false;
            if (!$img) return $this->keAsli($asli);

            list($w, $h) = $info;
            $mime = $info['mime'];
            $nw = min($w, $lebar);
            $nh = max(1, (int) round($h * $nw / max(1, $w)));
            $baru = imagecreatetruecolor($nw, $nh);
            imagealphablending($baru, false);
            imagesavealpha($baru, true);
            imagefill($baru, 0, 0, imagecolorallocatealpha($baru, 255, 255, 255, 127));
            imagecopyresampled($baru, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            ob_start();
            if (function_exists('imagewebp')) {
                $ok = imagewebp($baru, null, 72);
                $mimeHasil = 'image/webp';
            } elseif ($mime === 'image/jpeg') {
                imageinterlace($baru, 1);
                $ok = imagejpeg($baru, null, 75);
                $mimeHasil = 'image/jpeg';
            } else {
                $ok = imagepng($baru, null, 9);
                $mimeHasil = 'image/png';
            }
            $hasil = ob_get_clean();
            imagedestroy($img);
            imagedestroy($baru);
            if (!$ok || $hasil === '') return $this->keAsli($asli);
            if (strlen($hasil) >= strlen($isi) && in_array($mime, $jenis, true)) {
                $hasil = $isi;
                $mimeHasil = $mime;
            }

            if (!is_dir($dir)) @mkdir($dir, 0775, true);
            @file_put_contents($dasar . '.' . array_search($mimeHasil, $jenis, true), $hasil, LOCK_EX);
            @file_put_contents(Gambar::fileUkuran($asli), json_encode([$w, $h]), LOCK_EX);
            return $this->kirim($hasil, $mimeHasil, 31536000);
        } catch (\Exception $e) {
            return $this->keAsli($asli);
        }
    }

    /** GET /segarkan/{kunci}: lihat App\Support\ApiCache::perbarui */
    public function segarkan($kunci)
    {
        \App\Support\ApiCache::perbarui($kunci);
        return response('', 204)->header('Cache-Control', 'no-store');
    }

    private function keAsli($asli)
    {
        return redirect()->away($asli, 302)->header('Cache-Control', 'no-store');
    }

    private function kirim($isi, $mime, $umur = 2592000)
    {
        return response($isi, 200, [
            'Content-Type' => $mime,
            'Content-Length' => strlen($isi),
            'Cache-Control' => 'public, max-age=' . $umur . ', immutable',
        ]);
    }

    // Cek kasar 64 titik: ada piksel transparan?
    private function adaTransparan($img, $w, $h)
    {
        for ($i = 0; $i < 8; $i++) for ($j = 0; $j < 8; $j++) {
            $c = imagecolorat($img, (int) (($w - 1) * $i / 7), (int) (($h - 1) * $j / 7));
            if ((($c >> 24) & 0x7F) > 0) return true;
        }
        return false;
    }
}
