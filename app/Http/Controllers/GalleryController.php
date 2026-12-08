<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client as GuzzleHttpClient;

class GalleryController extends Controller
{
    /**
     * main callback from called route uri
     */
    public function index()
    {
        $client = new GuzzleHttpClient;
        $get_base = $this->getBaseApi();
        $query = [
                    'query' => 'merchant_id='.config('guestpro.merchant_id'),
                    'page_size' => 100,
                    'page' => 1
                ];
        try{
            $response = \App\Support\ApiCache::get('gallery', $query);

            if ($response['success'] == true) {

                $result = array(
                    'base' => $get_base,
                    'data' => $response['data'],
                    'list' => $response['data']['detail_list']['data']
                );
                return view(config('guestpro.theme').'.gallery',$result);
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
}
