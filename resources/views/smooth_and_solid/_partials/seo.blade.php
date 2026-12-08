{{--
  SEO <head> (24 Nov 2026). Dipanggil dari _layout/base.blade.php; isinya SAMA di kelima tema.
  - Judul Google  : meta_title halaman (diisi di admin) -> "judul halaman - nama hotel" -> meta_title website -> nama hotel.
  - Deskripsi     : meta_description halaman -> teks halaman (tanpa HTML, maks 160) -> meta_description website -> deskripsi hotel.
                    Deskripsi < 50 karakter (mis. "Contact & Location") dilewati bila ada yang lebih panjang.
  - canonical, og:* dan twitter:* memakai judul + deskripsi yang sama, tanpa tag HTML mentah.
  - Schema Hotel (JSON-LD) dasar dari profil hotel, HANYA bila "custom header code" belum berisi application/ld+json.
--}}
@php
  $seo_pd = (isset($page_data) && is_array($page_data)) ? $page_data : [];
  $seo_co = (isset($base['company']) && is_array($base['company'])) ? $base['company'] : [];
  $seo_gs = (isset($base['general_setting']) && is_array($base['general_setting'])) ? $base['general_setting'] : [];
  $seo_teks = function ($v) {
    if (!is_string($v) && !is_numeric($v)) return '';
    $v = preg_replace('/<(br|\/p|\/li|\/h[1-6]|\/div)\b[^>]*>/i', ' ', (string) $v);
    $v = html_entity_decode(strip_tags($v), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', $v)));
  };
  $seo_potong = function ($s, $n) {
    if (mb_strlen($s) <= $n) return $s;
    $s = mb_substr($s, 0, $n - 1);
    $sp = mb_strrpos($s, ' ');
    return rtrim($sp > $n * 0.6 ? mb_substr($s, 0, $sp) : $s, " ,.;:-") . '…';
  };
  $seo_hotel = $seo_teks($seo_co['name'] ?? '');

  // Judul
  $seo_nama = $seo_teks($seo_pd['title'] ?? ($seo_pd['name'] ?? ''));
  $seo_mt = $seo_teks($seo_pd['meta_title'] ?? '');
  if ($seo_mt !== '') {
    $seo_title = ($seo_hotel === '' || mb_stripos($seo_mt, $seo_hotel) !== false) ? $seo_mt : $seo_mt . ' - ' . $seo_hotel;
  } elseif ($seo_nama !== '' && mb_strtolower($seo_nama) !== mb_strtolower($seo_hotel)) {
    $seo_title = $seo_hotel === '' ? $seo_nama : $seo_nama . ' - ' . $seo_hotel;
  } else {
    $seo_gmt = $seo_teks($seo_gs['meta_title'] ?? '');
    $seo_title = $seo_gmt !== '' ? $seo_gmt : ($seo_hotel !== '' ? $seo_hotel : $seo_nama);
  }

  // Deskripsi: kandidat pertama yang >= 50 karakter, selain itu yang pertama tidak kosong.
  $seo_calon = [];
  foreach ([
    $seo_pd['meta_description'] ?? '', $seo_pd['description'] ?? '', $seo_pd['sub_title'] ?? '',
    $seo_gs['meta_description'] ?? '', $seo_co['description_en'] ?? '', $seo_co['description'] ?? '',
  ] as $seo_c) {
    $seo_c = $seo_teks($seo_c);
    if ($seo_c !== '' && mb_strtolower($seo_c) !== mb_strtolower($seo_nama)) $seo_calon[] = $seo_c;
  }
  $seo_desc = '';
  foreach ($seo_calon as $seo_c) { if (mb_strlen($seo_c) >= 50) { $seo_desc = $seo_c; break; } }
  if ($seo_desc === '' && $seo_calon) $seo_desc = $seo_calon[0];
  $seo_desc = $seo_potong($seo_desc, 160);
  $seo_kw = $seo_teks($seo_pd['meta_keyword'] ?? '');

  // Foto: foto halaman -> foto pertama daftar foto -> foto hotel.
  $seo_img = '';
  foreach ([$seo_pd['image'] ?? null, $seo_pd['image_list'] ?? null] as $seo_im) {
    if ($seo_img !== '') break;
    if (is_string($seo_im) && preg_match('#^https?://#i', $seo_im)) $seo_img = $seo_im;
    elseif (is_array($seo_im) && isset($seo_im[0]) && is_array($seo_im[0]) && !empty($seo_im[0]['image_url'])) $seo_img = (string) $seo_im[0]['image_url'];
  }
  if ($seo_img === '' && !empty($seo_co['image_url']) && is_string($seo_co['image_url'])) $seo_img = $seo_co['image_url'];

  $seo_url = url()->current();
  $seo_home = rtrim(url('/'), '/') . '/';

  // Schema Hotel dasar (hanya bila hotel belum memasang JSON-LD sendiri lewat custom header code).
  $seo_head = !empty($seo_gs['use_custom_header_code']) ? (string) ($seo_gs['custom_header_code'] ?? '') : '';
  $seo_schema = null;
  if ($seo_hotel !== '' && stripos($seo_head, 'application/ld+json') === false) {
    $seo_schema = ['@context' => 'https://schema.org', '@type' => 'Hotel', 'name' => $seo_hotel, 'url' => $seo_home];
    $seo_hd = $seo_potong($seo_teks($seo_co['description_en'] ?? ($seo_co['description'] ?? '')), 300);
    if ($seo_hd !== '') $seo_schema['description'] = $seo_hd;
    if (!empty($seo_co['image_url']) && is_string($seo_co['image_url'])) $seo_schema['image'] = $seo_co['image_url'];
    if (!empty($seo_co['phone'])) $seo_schema['telephone'] = (string) $seo_co['phone'];
    if (!empty($seo_co['email'])) $seo_schema['email'] = (string) $seo_co['email'];
    $seo_alamat = $seo_teks($seo_co['address'] ?? '');
    if ($seo_alamat !== '') {
      $seo_schema['address'] = array_filter(['@type' => 'PostalAddress', 'streetAddress' => $seo_alamat,
        'addressLocality' => $seo_teks($seo_co['location_name'] ?? ''), 'postalCode' => $seo_teks($seo_co['postcode'] ?? '')]);
    }
    if (is_numeric($seo_co['latitude'] ?? null) && is_numeric($seo_co['longitude'] ?? null) && (float) $seo_co['latitude'] != 0.0) {
      $seo_schema['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => (float) $seo_co['latitude'], 'longitude' => (float) $seo_co['longitude']];
    }
    $seo_same = array_values(array_filter(array_map(function ($u) { return is_string($u) && preg_match('#^https?://#i', $u) ? $u : null; },
      [$seo_co['facebook_link'] ?? null, $seo_co['instagram_link'] ?? null, $seo_co['tripadvisor_link'] ?? null, $seo_co['youtube_link'] ?? null, $seo_co['tiktok_link'] ?? null])));
    if ($seo_same) $seo_schema['sameAs'] = $seo_same;
  }
@endphp
    <title>{{ $seo_title }}</title>
    @if($seo_desc !== '')<meta name="description" content="{{ $seo_desc }}">@endif

    @if($seo_kw !== '')<meta name="keywords" content="{{ $seo_kw }}">@endif

    <link rel="canonical" href="{{ $seo_url }}" />
    <!-- Open Graph -->
    @if($seo_hotel !== '')<meta property="og:site_name" content="{{ $seo_hotel }}" />@endif

    <meta property="og:title" content="{{ $seo_title }}" />
    @if($seo_desc !== '')<meta property="og:description" content="{{ $seo_desc }}" />@endif

    <meta property="og:url" content="{{ $seo_url }}" />
    <meta property="og:type" content="website" />
    @if($seo_img !== '')<meta property="og:image" content="{{ $seo_img }}" />@endif

    <!-- Twitter card -->
    <meta name="twitter:card" content="{{ $seo_img !== '' ? 'summary_large_image' : 'summary' }}" />
    <meta name="twitter:title" content="{{ $seo_title }}" />
    @if($seo_desc !== '')<meta name="twitter:description" content="{{ $seo_desc }}" />@endif

    <meta name="twitter:url" content="{{ $seo_url }}" />
    @if($seo_img !== '')<meta name="twitter:image" content="{{ $seo_img }}" />@endif

    @if($seo_schema)
    <script type="application/ld+json">{!! json_encode($seo_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
