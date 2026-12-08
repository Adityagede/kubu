<?php

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (preg_match('~^demo(?:/|$)~', $path)) {
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Booking demo lokal. Tidak ada pemesanan yang dibuat.';
    return;
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Demo hanya menerima GET.']);
    return;
}

$site = getenv('KUBUTROPIS_DEMO_SITE') ?: 'http://127.0.0.1:8313';
$source = str_replace('@SITE@', $site, file_get_contents(__DIR__.'/guestpro-demo.json'));
$fixtures = json_decode($source, true, flags: JSON_THROW_ON_ERROR);

if (!array_key_exists($path, $fixtures)) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Halaman ini belum punya data contoh.']);
    return;
}

echo json_encode(['success' => true, 'data' => $fixtures[$path]], JSON_THROW_ON_ERROR);
