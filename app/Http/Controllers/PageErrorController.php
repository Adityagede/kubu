<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client as GuzzleHttpClient;

class PageErrorController extends Controller
{
    /**
     * main callback from called route uri
     */
    public function index($err_code, $err_reason)
    {
        $err_status=[
            'err_code' => $err_code,
            'err_reason' => $err_reason
        ]; 
        // Kirim status HTTP yang sebenarnya (404, dst.), bukan 200: tanpa ini Google menganggap halaman error sebagai halaman asli (soft 404).
        $status = (is_numeric($err_code) && $err_code >= 400 && $err_code <= 599) ? (int) $err_code : 503;
        return response()->view(config('guestpro.theme').'.error_page', $err_status, $status);
    }
}
