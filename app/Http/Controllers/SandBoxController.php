<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client as GuzzleHttpClient;

class SandBoxController extends Controller
{
    public function index()
    {
        $client = new GuzzleHttpClient;
        $res = $client->request('GET', config('guestpro.base_gpwebbuilder_api').'home/'.config('guestpro.company_id'));
                // $res = $client->request('GET', config('guestpro.base_gpwebbuilder_api').'home/test');
        echo $res->getStatusCode();
        echo $res->getBody();
        echo "Alhamdulillah.. :)";
    }
}
