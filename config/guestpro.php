<?php

return [
    'demo' => env('GUESTPRO_DEMO', false),
    'theme' => env('THEME', 'smooth_and_solid'),
    'base_api_url' => env('BASE_API_URL', ''),
    'merchant_id' => env('MERCHANT_ID', ''),
    'base_booking_url' => env('BASE_BOOKING_URL', 'https://secure.guestpro.net'),
    'api_cache_detik' => env('API_CACHE_DETIK'),
    'gambar_hosts' => env('GAMBAR_HOSTS', 'dksw6vf0i66fe.cloudfront.net,d2trduwpv644vn.cloudfront.net,guestapps.s3-ap-southeast-1.amazonaws.com,guestapps.s3.ap-southeast-1.amazonaws.com'),
    'kontras_otomatis' => env('KONTRAS_OTOMATIS', true),
    'be_app_url' => env('BE_APP_URL', ''),
    'be_merchant_code' => env('BE_MERCHANT_CODE', ''),
    'company_id' => env('COMPANY_ID', ''),
    'use_inwebsite_booking' => env('USE_INWEBSITE_BOOKING', false),
    'base_gpwebbuilder_api' => env('BASE_GPWEBBUILDER_API'),
    'be_base_api' => env('BE_BASE_API', ''),
    'be_base_url' => env('BE_BASE_URL', ''),
    'be_company_code' => env('BE_COMPANY_CODE', ''),
    'be_ps_bar_frtp' => env('BE_PS_BAR_FRTP', ''),
];
