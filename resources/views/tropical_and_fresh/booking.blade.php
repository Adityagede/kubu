@extends(config('guestpro.theme').'._layout.base',[
    'company'=> $company,
    'general_setting'=> $general_setting,
    'rooms'=> $rooms,
    'news_and_event'=> $news_and_event,
    'special_offers'=> $special_offers,
    'nearby'=> $nearby,
    'title'=> $booking['title'],
    'meta_title'=> $booking['meta_title'],
    'description'=> $booking['meta_description'],
    'keyword'=> $booking['meta_keyword'],
    'image'=> $booking['image']
  ])
@section('custom_css')
<link rel="stylesheet" href="{{ asset('config/gp_be_config.css') }}">
<link rel="stylesheet" href="{{ asset('assets/disc/guestpro-bookingforms-1.2/static/css/app.fc5d17444eb2a3d77aa08f10e72e0b7e.css') }}">
<style>
    .btn_be-primary{
        background-color: #c0392b;
        border-color: #c0392b;
        color: rgba(255,255,255,1);
    }
    .btn_be-primary:hover{
        background-color: rgb(172,37,23);
        border-color: rgb(172,37,23);
        color: rgba(255,255,255,1);
    }
</style>
@stop
@section('content')
<!-- top section -->
<div class="w-100 d-block bg-img" style="background-image:url('{{ \App\Support\Gambar::url($booking['image']) }}');height:300px;"></div>
<div id=top class=thebg>
    <div id=app></div>
</div>
<br><br>
@stop
@section('custom_js')
<!--   Core JS Files   -->
<script src="{{ asset(config('guestpro.theme').'/js/core/jquery.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/core/popper.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/core/bootstrap-material-design.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/plugins/moment.min.js') }}"></script>
<!--	Plugin for the Datepicker, full documentation here: https://github.com/Eonasdan/bootstrap-datetimepicker -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-datetimepicker.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/material-kit.js?v=2.1.1') }}" type="text/javascript"></script>
<!-- Booking Engine Script -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/script.min.js') }}"></script>
<script type="text/javascript" src="{{ route('gp_be_config.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/disc/guestpro-bookingforms-1.2/static/js/manifest.8dee6917b5d4bbeb0b06.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/disc/guestpro-bookingforms-1.2/static/js/vendor.61f14de5b5aa36033ac6.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/disc/guestpro-bookingforms-1.2/static/js/app.c348a4f3a43a930ec80c.js') }}"></script>
@stop