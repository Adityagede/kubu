<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class CaptchaController extends Controller
{
    /**
     * main callback from called refreshcaptcha  on route uri
     */
    public function refresh_captcha()
    {
        return response()->json(['captcha'=>captcha_src('flat')]);
    }
}
