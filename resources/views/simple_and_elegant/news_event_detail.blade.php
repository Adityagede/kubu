@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])

@section('custom_css')
  <link rel="stylesheet" href="{{ asset('assets/disc/Lightpick-master/css/lightpick.css?v=0.0.9') }}">
  <style>
    .lightpick-container > .lightpick-inner > .months > .month > .title{
      margin-bottom:0px !important;
    }
  </style>
@stop
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="section section-header">
  <div class="bg-img w-100 top-section" style="background-image: url('{{ \App\Support\Gambar::url($data['image']) }}');height: 450px !important;"></div>
</div>

<!-- room info -->
<div class="section section-we-do-1 pb-0">
  <div class="container">
    <div class="row mb-5">
      <div class="col-xs-12 col-sm-12 col-md-7 col-lg-7 root-full-p">
        <h3 class="mb-2 mt-3">{{$data['title']}}</h3>
        <span class="mb-4 small" style="display: block;"><i class="fa fa-calendar text-brown mr-2"></i> {{date_format(date_create($data['created_at']),'d F Y')}}</span>
        <div class="w-100 mb-3">
          <img alt="{{ strip_tags(($data['title'] ?? '') ?: (($data['name'] ?? '') ?: (($data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::url($data['image']) }}" class="img-responsive w-100">
        </div>
        <p>{!!$data['description']!!}</p>
        <h4 class="mb-2">Share this :</h4>
        <div class="w-100">
          <a href="http://www.facebook.com/sharer/sharer.php?u={{route('news_and_event_detail',$data['slug'])}}" class="btn btn-lg text-brown d-inline-block mr-3 p-1 border-0">
            <i class="fa fa-facebook-square fa-2x"></i>
          </a>
          <a href="http://twitter.com/share?url={{route('news_and_event_detail',$data['slug'])}}&text={{$data['title']}}" class="btn btn-lg text-brown d-inline-block p-1 border-0">
            <i class="fa fa-twitter-square fa-2x"></i>
          </a>
        </div>
      </div>
      <div class="col-xs-12 col-sm-8 col-md-3 col-lg-3 col-sm-offset-2 col-md-offset-2 col-lg-offset-2">
        <div class="row section-contact-2 mb-5 mt-3">
          <div class="title mb-4">
            <h4 class="mt-0">Check Availabilty</h4>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
          </div>
          <div class="col-md-12 mb-1">
            <div class="form-group">
              <label>Arrival Date</label>
              <input class="bkf_arrival-input form-control be-border" id="checkin_input" type="text" placeholder="Arrival">
            </div>
          </div>
          <div class="col-md-12 mb-1">
            <div class="form-group">
              <label>Departure Date</label>
              <input class="bkf_departure-input form-control be-border" id="checkout_input" type="text" placeholder="Departure">
            </div>
          </div>
          <div class="col-md-12 mb-1">
            <div class="form-group">
              <label>Promo Code</label>
              <input class="bkf_promocode-input form-control be-border" id="promo_input" type="text" placeholder="Promo Code">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <div id="sdb_button_handle">
                <button class="bkf_button_handle btn btn-lg btn-black btn-contact w-100" onclick="goto_be()" type="button">Book Now <i class="fa fa-calendar"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@stop
@section('custom_js')
<!--   core js files    -->
<script src="{{ asset(config('guestpro.theme').'/js/jquery-1.11.2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/moment.min.js') }}"></script>
<script src="{{ asset(config('guestpro.theme').'/js/bootstrap.js') }}" type="text/javascript"></script>
<!--   file for adding vertical points where we activate the elements animation   -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/jquery.waypoints.min.js') }}"></script>
<!--  js library for devices recognition -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/modernizr.js') }}"></script>
<!--   file where we handle all the script from the Rubik page   -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/rubick.min.js') }}"></script>
<!-- GP Script -->
<script type="text/javascript" src="{{ route('gp_be_config.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/disc/Lightpick-master/lightpick.js?v=0.0.9') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/script.min.js') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/new_be_script.js') }}"></script>
@stop