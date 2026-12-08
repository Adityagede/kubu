<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client as GuzzleHttpClient;
use Illuminate\Http\Request;

/**
 * /booking: dulu memuat halaman form dari API lama (gp-wb-api.guestpro.id) yang kini mati, dan template-nya memakai variabel lama
 * di kelima tema, jadi halaman ini hang/error. Sekarang: arahkan ke booking engine GuestPro hotel (secure.guestpro.net/<kode>),
 * yaitu alur booking yang berlaku. Kalau kode hotel tidak terbaca, kembali ke beranda. Tidak pernah menampilkan error.
 *
 * ?date_checkin=YYYY-MM-DD&date_checkout=YYYY-MM-DD&coupon=KODE (dari form tanggal) diteruskan ke pencarian kamar:
 * /<kode>/hotel-filter-redirect/<check-in>/<check-out>/<promo>. Tanpa check-in yang valid: halaman hotel biasa.
 */
class BookingController extends Controller
{
    public function index(Request $request)
    {
        $kode = null;
        try {
            $client = new GuzzleHttpClient;
            $res = $client->request('GET', config('guestpro.base_api_url') . 'base',
                ['query' => 'merchant_id=' . config('guestpro.merchant_id'), 'timeout' => 15, 'http_errors' => false]);
            $j = json_decode((string) $res->getBody(), true);
            if (is_array($j) && !empty($j['success']) && !empty($j['data']['company']['code'])) {
                $kode = $j['data']['company']['code'];
            }
        } catch (\Exception $e) {
            $kode = null;
        }
        $tujuan = $kode
            ? rtrim(config('guestpro.base_booking_url'), '/') . '/' . rawurlencode($kode) . $this->pencarian($request)
            : url('/');
        return redirect()->away($tujuan, 302);
    }

    // Bagian alamat untuk pencarian kamar, atau '' kalau check-in tidak ada / tidak valid.
    private function pencarian(Request $request)
    {
        $masuk = $this->tanggal($request->query('date_checkin'));
        if (!$masuk) return '';
        $keluar = $this->tanggal($request->query('date_checkout'));
        if (!$keluar || $keluar <= $masuk) $keluar = $masuk->modify('+1 day');

        $promo = $request->query('coupon');
        $promo = is_string($promo) ? trim($promo) : '';
        // Kosong, terlalu panjang, atau berisi karakter yang bisa mengubah struktur alamat: anggap tanpa promo
        if ($promo === '' || strlen($promo) > 50 || preg_match('#[/\\\\\x00-\x1f]|^\.+$#', $promo)) $promo = 'promo_code_empty';

        return '/hotel-filter-redirect/' . $masuk->format('Y-m-d') . '/' . $keluar->format('Y-m-d') . '/' . rawurlencode($promo);
    }

    private function tanggal($v)
    {
        if (!is_string($v) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $v)) return null;
        $t = \DateTimeImmutable::createFromFormat('!Y-m-d', $v);
        return ($t && $t->format('Y-m-d') === $v) ? $t : null;   // tolak tanggal seperti 2026-02-31
    }
}
