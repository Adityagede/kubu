<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use GuzzleHttp\Client as GuzzleHttpClient;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Data dasar hotel. $pakaiCache=false bila butuh data rahasia (mis. secret reCAPTCHA): data itu tidak pernah disimpan di cache.
     */
    public function getBaseApi($pakaiCache = true)
    {
        $client = new GuzzleHttpClient;
        try{
            $opsi = ['query' => 'merchant_id='.config('guestpro.merchant_id')];
            if ($pakaiCache) {
                $response = \App\Support\ApiCache::get('base', $opsi);
            } else {
                $res = $client->request('GET', config('guestpro.base_api_url').'base', $opsi);
                $response = json_decode($res->getBody(), true);
            }

            if($response['success'] == true){
                return $response['data'];
            }else{
               $err_status=[
                    'err_code' => '',
                    'err_reason' => $response['message']
                ]; 
                return view(config('guestpro.theme').'.error_page',$err_status);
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
            return view(config('guestpro.theme').'.error_page',$err_status);
        }
    }
}
