@extends(config('guestpro.theme').'._layout.base',[
    'company'=> $company,
    'general_setting'=> $general_setting,
    'rooms'=> $rooms,
    'news_and_event'=> $news_and_event,
    'special_offers'=> $special_offers,
    'nearby'=> $nearby,
    'title'=> $err_info['err_code']." - Page Not Found",
    'meta_title'=> $err_info['err_code']." - Page Not Found",
    'description'=> $err_info['err_code'].", Page Not Found. Ooooups! Looks like you got lost.",
    'keyword'=> $err_info['err_code'].", Page Not Found",
    'image'=> asset(config('guestpro.theme').'/img/bg.jpg')
    ])
@section('content')
<div class="section section-header">
    <div class="parallax pattern-image"> 
        <img alt="{{ strip_tags((($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))) }}" src="{{ asset(config('guestpro.theme').'/img/rubik_background.jpg') }}"/>
        
        <div class="container"> 
                <div class="content">
                <h1>{{$err_info['err_code']}}</h1>
                <div class="separator-container">
                        <div class="separator line-separator">✻</div>
                    </div>
                <h5>{{$err_info['err_reason']}} :(</h5>
            </div>               
        </div>
    </div>
</div>
@stop
@section('custom_js')
<!--   core js files    -->
<script src="{{ asset(config('guestpro.theme').'/js/jquery-1.11.2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/bootstrap.js') }}" type="text/javascript"></script>
<!--   file for adding vertical points where we activate the elements animation   -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/jquery.waypoints.min.js') }}"></script>
<!--  js library for devices recognition -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/modernizr.js') }}"></script>
<!--   file where we handle all the script from the Rubik page   -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/rubick.min.js') }}"></script>
@stop