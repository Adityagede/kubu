<?php

namespace App\Support;

use GuzzleHttp\Client as GuzzleHttpClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Cache;

/**
 * GET ke API website builder, jawabannya disimpan sebentar di cache supaya halaman tidak menunggu 2 panggilan API tiap dibuka.
 *  - Umur < API_CACHE_DETIK (bawaan 60): langsung dari cache.
 *  - Lebih tua, maks 24 jam: kirim yang lama dulu; setelah halaman selesai dimuat, browser memanggil /segarkan/{kunci}
 *    (lihat _partials/muat_nanti) untuk memperbaruinya. Tidak bergantung jenis hosting PHP.
 *    Tema tanpa script itu memperbarui langsung, dan memakai data lama hanya kalau API mati.
 *  - Hanya jawaban sukses yang disimpan. Data rahasia (password, secret, cPanel) DIBUANG sebelum disimpan.
 * Bawaan hanya aktif di tema smooth_and_solid. API_CACHE_DETIK=0 mematikan, angka lain mengaktifkan di tema apa pun.
 */
class ApiCache
{
    const SIMPAN_DETIK = 86400;

    private static $basi = [];

    /** Kunci data lama yang dipakai halaman ini dan perlu diperbarui oleh browser. */
    public static function basi()
    {
        return array_keys(self::$basi);
    }

    public static function detik()
    {
        $bawaan = config('guestpro.theme') === 'smooth_and_solid' ? 60 : 0;
        return max(0, (int) (config('guestpro.api_cache_detik') ?? $bawaan));
    }

    /** Isi JSON (array). Kegagalan API tetap melempar RequestException seperti Guzzle biasa. */
    public static function get($path, array $opsi)
    {
        $detik = self::detik();
        if ($detik === 0) return self::ambil($path, $opsi);

        $kunci = 'api_v1_' . sha1(config('guestpro.base_api_url') . '|' . $path . '|' . json_encode($opsi));
        $lama = self::baca($kunci);
        if ($lama !== null) {
            if (time() - $lama['t'] < $detik) return $lama['d'];
            if (config('guestpro.theme') === 'smooth_and_solid') {
                self::$basi[$kunci] = true;
                return $lama['d'];
            }
        }
        try {
            $data = self::ambil($path, $opsi);
        } catch (RequestException|ConnectException $e) {
            if ($lama !== null && !self::sudahDihapus($e)) return $lama['d'];
            throw $e;
        }
        self::simpan($kunci, $path, $opsi, $data);
        return $data;
    }

    /** Cache sitemap versi lama menyimpan data API apa adanya, termasuk data rahasia: hapus begitu versi ini dipakai. */
    public static function hapusCacheLama()
    {
        try {
            Cache::forget('seo_data_' . config('guestpro.merchant_id'));
        } catch (\Exception $e) {
            // Folder cache tidak bisa ditulis: dicoba lagi nanti.
        }
    }

    /** Salinan data tanpa field rahasia. */
    public static function tanpaRahasia($data)
    {
        if (!is_array($data)) return $data;
        $hasil = [];
        foreach ($data as $k => $v) {
            if (is_string($k) && preg_match('/passw|secret|cpanel|private_key|access_token|api_key/i', $k)) continue;
            $hasil[$k] = self::tanpaRahasia($v);
        }
        return $hasil;
    }

    private static function ambil($path, array $opsi)
    {
        $res = (new GuzzleHttpClient)->request('GET', config('guestpro.base_api_url') . $path, $opsi);
        return json_decode((string) $res->getBody(), true);
    }

    /**
     * Dipanggil /segarkan/{kunci}. Alamat API diambil dari cache, bukan dari pengunjung, jadi kunci yang tidak dikenal
     * atau datanya masih baru tidak memicu panggilan API.
     */
    public static function perbarui($kunci)
    {
        $lama = self::baca($kunci);
        if ($lama === null || !isset($lama['p'], $lama['o']) || time() - $lama['t'] < self::detik()) return;
        try {
            // Satu proses saja yang memperbarui (kunci 1 menit).
            if (!Cache::add($kunci . '_kunci', 1, 60)) return;
            $data = self::ambil($lama['p'], $lama['o'] + ['timeout' => 20, 'connect_timeout' => 5]);
            if (is_array($data) && isset($data['success']) && !$data['success']) Cache::forget($kunci);
            else self::simpan($kunci, $lama['p'], $lama['o'], $data);
        } catch (RequestException|ConnectException $e) {
            if (self::sudahDihapus($e)) Cache::forget($kunci);
        } catch (\Exception $e) {
            // API atau folder cache bermasalah: pertahankan data lama.
        }
    }

    // Data sudah dihapus di admin (bukan gangguan sementara)
    private static function sudahDihapus(RequestException|ConnectException $e)
    {
        return $e instanceof RequestException && $e->hasResponse() && in_array($e->getResponse()->getStatusCode(), [404, 410], true);
    }

    private static function baca($kunci)
    {
        try {
            $v = Cache::get($kunci);
            return (is_array($v) && isset($v['t'], $v['d'])) ? $v : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private static function simpan($kunci, $path, array $opsi, $data)
    {
        if (!is_array($data) || empty($data['success']) || !isset($data['data'])) return;
        self::hapusCacheLama();
        try {
            Cache::put($kunci, ['t' => time(), 'p' => $path, 'o' => $opsi, 'd' => self::tanpaRahasia($data)], self::SIMPAN_DETIK);
        } catch (\Exception $e) {
            // Folder cache tidak bisa ditulis: halaman tetap jalan tanpa cache.
        }
    }
}
