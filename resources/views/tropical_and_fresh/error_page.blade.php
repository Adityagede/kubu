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
<div class="page-header error-page header-filter" style="background-image: url('{{asset(config('guestpro.theme').'/img/bg.jpg')}}')">
<!--   you can change the color of the filter page using: data-color="blue | green | orange | red | purple" -->
    <div class="container">
    <div class="row">
        <div class="col-md-12">
        <h1 class="title">{{$err_info['err_code']}}</h1>
        <h2 class="description">{{$err_info['err_reason']}} :(</h2>
        <h4 class="description">Ooooups! Sorry..</h4>
        <!-- <h4 class="description">Ooooups! Looks like you got lost.</h4> -->
        </div>
    </div>
    </div>
</div>
@stop
@section('custom_js')
<!--   Core JS Files   -->
<script src="{{ asset(config('guestpro.theme').'/js/core/jquery.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/core/popper.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/core/bootstrap-material-design.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/plugins/moment.min.js') }}"></script>
<!--	Plugin for the Datepicker, full documentation here: https://github.com/Eonasdan/bootstrap-datetimepicker -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-datetimepicker.min.js') }}" type="text/javascript"></script>
<!--	Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-tagsinput.min.js') }}"></script>
<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Material Kit: parallax effects, scripts for the example pages etc -->
<script src="{{ asset(config('guestpro.theme').'/js/material-kit.js?v=2.1.1') }}" type="text/javascript"></script>
@stop