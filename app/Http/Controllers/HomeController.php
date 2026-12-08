<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client as GuzzleHttpClient;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        $client = new GuzzleHttpClient;

        $get_base = $this->getBaseApi();
        $query = ['query' => 'merchant_id='.config('guestpro.merchant_id')];

        try{
            $response = \App\Support\ApiCache::get('home', $query);

            if ($response['success'] == true) {
                $result = array(
                    'base' => $get_base,
                    'data' => $response['data']
                );
                return view(config('guestpro.theme').'.home',$result);
            }
            else{
                $err_status=[
                    'err_code' => '',
                    'err_reason' => $response['message']
                ]; 
                return response()->view(config('guestpro.theme').'.error_page',$err_status,404);
            }
        }
        catch(\GuzzleHttp\Exception\RequestException|\GuzzleHttp\Exception\ConnectException $e){
            if (($e instanceof \GuzzleHttp\Exception\RequestException && $e->hasResponse())) {
                $err_status=[
                    'err_code' => $e->getResponse()->getStatusCode(),
                    'err_reason' => $e->getResponse()->getReasonPhrase()
                ];
            }
            else{
                $err_status=[
                    'err_code' => 'service not return response',
                    'err_reason' => 'service not return response'
                ];
            }
            return app(PageErrorController::class)->index($err_status['err_code'], $err_status['err_reason']);
        }

    }

    public static function routeParser($data,$is_detail=false){
        if($data == 'BASE_HOME'){
            return 'home';
        }else if($data == 'BASE_ROOMS'){
            return $is_detail ? 'room_detail' : 'rooms';
        }else if($data == 'BASE_FACILITY'){
            return 'facilities';
        }else if($data == 'BASE_SPECIAL_OFFERS'){
            return $is_detail ? 'special_offer_detail' : 'special_offer';
        }else if($data == 'BASE_NEWS_EVENT'){
            return $is_detail ? 'news_and_event_detail' : 'news_and_event';
        }else if($data == 'BASE_GALLERY'){
            return 'gallery';
        }else if($data == 'BASE_NEARBY'){
            return $is_detail ? 'nearby_detail' : 'nearby';
        }else if($data == 'BASE_CONTACT_LOCATION'){
            return 'contact';
        }else{
            return $data;
        }
    }
}
