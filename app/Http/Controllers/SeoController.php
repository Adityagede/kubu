<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client as GuzzleHttpClient;
use Illuminate\Support\Facades\Cache;

/**
 * GET /sitemap.xml : semua halaman publik (halaman dasar, detail kamar/sekitar/penawaran/berita, halaman /page/... dari menu).
 * GET /llms.txt    : ringkasan hotel untuk mesin AI (llmstxt.org): profil, kontak, halaman, kamar, penawaran, tautan booking.
 * Data dari API website builder yang sama dengan halaman; disimpan 1 jam di cache. Gagal baca API -> 503.
 */
class SeoController extends Controller
{
    private function api($path)
    {
        try {
            $res = (new GuzzleHttpClient)->request('GET', config('guestpro.base_api_url') . $path,
                ['query' => 'merchant_id=' . config('guestpro.merchant_id'), 'timeout' => 15, 'http_errors' => false]);
            $j = json_decode((string) $res->getBody(), true);
            return (is_array($j) && !empty($j['success']) && isset($j['data'])) ? \App\Support\ApiCache::tanpaRahasia($j['data']) : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function data()
    {
        \App\Support\ApiCache::hapusCacheLama();
        return Cache::remember('seo_data_v2_' . config('guestpro.merchant_id'), 3600, function () {
            $d = ['base' => $this->api('base')];
            if (!is_array($d['base'])) return null;
            foreach (['home' => 'home', 'room' => 'room', 'nearby' => 'nearby', 'special_offer' => 'special-offer', 'news' => 'news-and-event',
                      'facility' => 'facility', 'gallery' => 'gallery', 'contact' => 'contact'] as $k => $p) {
                $d[$k] = $this->api($p);
            }
            return $d;
        });
    }

    // Item aktif di detail_list (bentuk paginasi {data:[...]}, atau langsung daftar).
    private function item($halaman)
    {
        if (!is_array($halaman) || empty($halaman['detail_list'])) return [];
        $l = $halaman['detail_list'];
        if (isset($l['data']) && is_array($l['data'])) $l = $l['data'];
        if (!is_array($l)) return [];
        return array_values(array_filter($l, function ($x) {
            return is_array($x) && !empty($x['slug']) && (!isset($x['is_active']) || $x['is_active'] !== false);
        }));
    }

    private function teks($v)
    {
        if (!is_string($v) && !is_numeric($v)) return '';
        $v = preg_replace('/<(br|\/p|\/li|\/h[1-6]|\/div)\b[^>]*>/i', ' ', (string) $v);
        return trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags($v), ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
    }

    // Halaman dasar yang aktif + halaman tambahan (/page/...) yang disebut menu atas/footer.
    private function halaman($d)
    {
        $u = ['/' => true];
        $peta = ['room' => '/rooms', 'facility' => '/facilities', 'gallery' => '/gallery', 'nearby' => '/nearby',
                 'special_offer' => '/special-offers', 'news' => '/news-and-event', 'contact' => '/contact'];
        foreach ($peta as $k => $p) {
            if (is_array($d[$k]) && (!isset($d[$k]['is_active']) || $d[$k]['is_active'] !== false)) $u[$p] = true;
        }
        $menu = array_merge(isset($d['base']['navbar']) && is_array($d['base']['navbar']) ? $d['base']['navbar'] : [],
                            isset($d['base']['footer']) && is_array($d['base']['footer']) ? $d['base']['footer'] : []);
        foreach ($menu as $m) {
            if (!is_array($m) || (isset($m['is_active']) && $m['is_active'] === false)) continue;
            $calon = [isset($m['direct_url']) ? $m['direct_url'] : null];
            foreach (['direct_url_multiple', 'item_list'] as $k) {
                if (!empty($m[$k]) && is_array($m[$k])) foreach ($m[$k] as $x) $calon[] = is_array($x) && isset($x['direct_url']) ? $x['direct_url'] : null;
            }
            foreach ($calon as $c) {
                if (is_string($c) && preg_match('#^/page/[a-z0-9\-_]+/?$#i', trim($c))) $u[rtrim(trim($c), '/')] = true;
            }
        }
        foreach ([['room', '/room/'], ['nearby', '/nearby/'], ['special_offer', '/special-offer/'], ['news', '/news-and-event/']] as $p) {
            foreach ($this->item($d[$p[0]]) as $x) $u[$p[1] . rawurlencode($x['slug'])] = true;
        }
        return array_keys($u);
    }

    public function sitemap()
    {
        $d = $this->data();
        if (!$d) return response('Service Unavailable', 503);
        $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($this->halaman($d) as $p) {
            $x .= '  <url><loc>' . e(url($p)) . '</loc>' . ($p === '/' ? '<priority>1.0</priority>' : '') . "</url>\n";
        }
        $x .= "</urlset>\n";
        return response($x, 200, ['Content-Type' => 'application/xml; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function llms()
    {
        $d = $this->data();
        if (!$d) return response('Service Unavailable', 503);
        $co = isset($d['base']['company']) && is_array($d['base']['company']) ? $d['base']['company'] : [];
        $gs = isset($d['base']['general_setting']) && is_array($d['base']['general_setting']) ? $d['base']['general_setting'] : [];
        $nama = $this->teks(isset($co['name']) ? $co['name'] : '');
        $t = '# ' . ($nama !== '' ? $nama : 'Hotel') . "\n\n";
        $ringkas = $this->teks(isset($d['home']['meta_description']) ? $d['home']['meta_description'] : '');
        if ($ringkas === '') $ringkas = $this->teks(isset($gs['meta_description']) ? $gs['meta_description'] : '');
        if ($ringkas !== '') $t .= '> ' . $ringkas . "\n\n";
        $desk = $this->teks(!empty($co['description_en']) ? $co['description_en'] : (isset($co['description']) ? $co['description'] : ''));
        if ($desk !== '') $t .= $desk . "\n\n";

        $t .= "## Contact\n\n";
        foreach (['Address' => trim($this->teks(isset($co['address']) ? $co['address'] : '') . ' ' . $this->teks(isset($co['postcode']) ? $co['postcode'] : '')),
                  'Phone' => $this->teks(isset($co['phone']) ? $co['phone'] : ''), 'WhatsApp' => $this->teks(isset($co['whatsapp_number']) ? $co['whatsapp_number'] : ''),
                  'Email' => $this->teks(isset($co['email']) ? $co['email'] : ''), 'Website' => url('/')] as $k => $v) {
            if ($v !== '') $t .= '- ' . $k . ': ' . $v . "\n";
        }
        if (!empty($co['code'])) $t .= '- Book direct (best rate): https://secure.guestpro.net/' . rawurlencode($co['code']) . "\n";
        $t .= "\n";

        $kamar = $this->item($d['room']);
        if ($kamar) {
            $t .= "## Rooms\n\n";
            foreach ($kamar as $x) {
                $n = $this->teks(isset($x['title']) ? $x['title'] : (isset($x['name']) ? $x['name'] : $x['slug']));
                $s = $this->teks(isset($x['description']) ? $x['description'] : '');
                $t .= '- [' . $n . '](' . url('/room/' . rawurlencode($x['slug'])) . ')' . ($s !== '' ? ': ' . mb_substr($s, 0, 220) : '') . "\n";
            }
            $t .= "\n";
        }
        $fas = isset($d['facility']['detail_list']) && is_array($d['facility']['detail_list']) ? $d['facility']['detail_list'] : [];
        if (isset($fas['data']) && is_array($fas['data'])) $fas = $fas['data'];
        $namaFas = array_values(array_filter(array_map(function ($x) {
            return is_array($x) ? $this->teks(!empty($x['name_en']) ? $x['name_en'] : (isset($x['name']) ? $x['name'] : '')) : '';
        }, $fas)));
        if ($namaFas) $t .= "## Facilities\n\n" . implode(', ', array_unique($namaFas)) . "\n\n";

        $of = $this->item($d['special_offer']);
        if ($of) {
            $t .= "## Special offers\n\n";
            foreach ($of as $x) $t .= '- [' . $this->teks(isset($x['title']) ? $x['title'] : $x['slug']) . '](' . url('/special-offer/' . rawurlencode($x['slug'])) . ")\n";
            $t .= "\n";
        }
        $sekitar = $this->item($d['nearby']);
        if ($sekitar) {
            $t .= "## Nearby\n\n";
            foreach ($sekitar as $x) $t .= '- [' . $this->teks(isset($x['title']) ? $x['title'] : $x['slug']) . '](' . url('/nearby/' . rawurlencode($x['slug'])) . ")\n";
            $t .= "\n";
        }
        $t .= "## Pages\n\n";
        foreach ($this->halaman($d) as $p) {
            if (preg_match('#^/(room|nearby|special-offer|news-and-event)/#', $p)) continue;
            $t .= '- ' . url($p) . "\n";
        }
        return response($t, 200, ['Content-Type' => 'text/plain; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']);
    }
}
