<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client as GuzzleHttpClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;

class ContactController extends Controller
{
    /**
     * main callback from called route uri
     */
    public function index()
    {
        $client = new GuzzleHttpClient;
        $get_base = $this->getBaseApi();
        $query = ['query' => 'merchant_id='.config('guestpro.merchant_id')];

        try{
            $response = \App\Support\ApiCache::get('contact', $query);

            if ($response['success'] == true) {
                $result = array(
                    'base' => $get_base,
                    'data' => $response['data']
                );
                return view(config('guestpro.theme').'.contact',$result);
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

    public function post_contact(Request $request)
    {
        abort_if(config('guestpro.demo'), 403, 'Contact submissions are disabled in the local demo.');

        $get_base = $this->getBaseApi(false); // butuh secret reCAPTCHA: langsung dari API
        $data['fullname'] = $request->post('fullname');
        $data['email'] = $request->post('email');
        $data['subject'] = $request->post('subject');
        $data['message'] = $request->post('message');
        $data['captcha'] = $request->post('captcha');
        // print_r($data);
        
        // $rules = ['captcha' => 'required|captcha'];
        // $input['captcha']=$request->post('captcha');
        // $validator = Validator::make($input, $rules);
        // print_r($validator->fails());
        


        $secret_key = $get_base['general_setting']['g_captcha_secret_key'];
        $verify = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST['g-recaptcha-response']);
        $response = json_decode($verify);

        if ($response->success) {
            
            $client = new GuzzleHttpClient;
            try{
                $ip_address=$request->header('cf-connecting-ip');
                if($ip_address==''){
                    $ip_address=$request->ip();
                  }

                $res = $client->request('POST', config('guestpro.base_api_url').'send-contact-email',[
                    'json' => [
                        'merchant_id' => config('guestpro.merchant_id'),
                        'full_name' => $request->post('fullname'),
                        'email' => $request->post('email'),
                        'subject' => $request->post('subject'),
                        'message' => $request->post('message'),
                        'ip_address' => $ip_address,
                        ]
                ]);
                $response=json_decode($res->getBody(),true);
                if ($response['success']==true) {
                    $status = array(
                        'submit_status' => array(
                            'error' => false,
                            'message' => 'Send Message Success!'
                        )
                    );
                    return Redirect::to('/contact#formstatus')
                                    ->withErrors($status);
                }
                else{
                    $status = array(
                        'submit_status' => array(
                            'error' => true,
                            'message' => 'We have some problem on sending Email Message!'
                        )
                    );
                    return Redirect::to('/contact#formstatus')
                                    ->withErrors($status);
                }
            }
            catch(\GuzzleHttp\Exception\RequestException|\GuzzleHttp\Exception\ConnectException $e){
                if (($e instanceof \GuzzleHttp\Exception\RequestException && $e->hasResponse())) {
                    $status = array(
                        'submit_status' => array(
                            'error' => true,
                            'message' => 'Opss... Sending Email Failed! Error '.$e->getResponse()->getStatusCode().', '.$e->getResponse()->getReasonPhrase()
                        )
                    );
                    return Redirect::to('/contact#formstatus')
                                    ->withInput($request->input())
                                    ->withErrors($status);
                }
                else{
                    $status = array(
                        'submit_status' => array(
                            'error' => true,
                            'message' => 'Opss... Sending Email Failed! Error service not return response'
                        )
                    );
                    return Redirect::to('/contact#formstatus')
                                    ->withInput($request->input())
                                    ->withErrors($status);
                                    response($data);
                                    print_r($data);
                }
            }

        }else{
            $status = array(
                'submit_status' => array(
                    'error' => true,
                    'message' => 'Captcha Not Valid!'
                )
            );
            return Redirect::to('/contact#formstatus')
                            ->withInput($request->input())
                            ->withErrors($status);
        }
    
        }

    
    }


