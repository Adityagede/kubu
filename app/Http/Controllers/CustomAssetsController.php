<?php

namespace App\Http\Controllers;

class CustomAssetsController extends Controller
{
    public function gp_be_config()
    {
        $engine = [
            'be_ps_frtp' => (string) config('guestpro.be_ps_bar_frtp'),
            'cp_c' => (string) config('guestpro.be_company_code'),
            'bs_l' => (string) config('guestpro.be_base_url'),
            'bs_api' => (string) config('guestpro.be_base_api'),
            'website_url' => (string) config('app.url'),
            'client_booking_url' => route('booking'),
        ];

        $forms = ['use_inwebsite_booking' => (bool) config('guestpro.use_inwebsite_booking')];

        return response(
            'var guestpro_bkengine_global = '.json_encode($engine, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES).";\n"
            .'var guestpro_bkforms_global = '.json_encode($forms, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES).";\n"
        );
    }
}
