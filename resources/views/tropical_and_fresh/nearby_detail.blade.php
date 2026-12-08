@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])
  <link rel="stylesheet" href="{{ asset('assets/disc/Lightpick-master/css/lightpick.css?v=0.0.9') }}">

@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="w-100 d-block bg-img" style="background-image:url('{{ \App\Support\Gambar::url($data['image']) }}');height:450px;"></div>

<!-- info -->
<div class="w-100 section-py">
  <div class="container">
    <div class="row">
      <div class="col-12 col-sm-12 col-md-8 col-lg-7 col-xl-7">
        <h3 class="title mb-4">{{$data['title']}}</h3>
        <div class="row mb-3">
          <div class="col-12 col-sm-12 col-md-7 col-lg-8 col-xl-8 align-self-center">
            <div class="row no-gutters mb-2">
              <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">
                <i class="material-icons g-text-primary">
                  place
                </i>
              </div>
              <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">
                <p class="text-dark ml-1 font-16">{{$data['address']}}</p>
              </div>
            </div>
            <div class="row no-gutters mb-2">
              <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">
                <i class="material-icons g-text-primary">
                  explore
                </i>
              </div>
              <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">
                <p class="text-dark ml-1 font-16">{{$data['distance']}} from property</p>
              </div>
            </div>
            <!--<div class="row no-gutters mb-2">-->
            <!--  <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">-->
            <!--    <i class="material-icons g-text-primary">-->
            <!--      link-->
            <!--    </i>-->
            <!--  </div>-->
            <!--  <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">-->
            <!--  @if(preg_match('/^(http|https)/' , $data['website_url']))-->
            <!--    <a href="{{$data['website_url']}}" target="_blank"><p class="text-dark ml-1 font-16">{{$data['website_url']}}</p></a>-->
            <!--  @else-->
            <!--    <a href="{{'http://'.$data['website_url']}}" target="_blank"><p class="text-dark ml-1 font-16">{{'http://'.$data['website_url']}}</p></a>-->
            <!--  @endif-->
            <!--  </div>-->
            <!--</div>-->
          </div>
          <div class="col-12 col-sm-12 col-md-5 col-lg-4 col-xl-4 align-self-center text-center">
            <a href="{{$data['gmaps_url']}}" role="button" class="btn g-btn-secondary mx-1">
              <i class="material-icons mr-1" style="position: relative;top: 8px;">near_me</i> Get Direction
            </a>
          </div>
        </div>
        <hr>
        <div class="w-100 d-table mb-3">
          <img alt="{{ strip_tags(($data['title'] ?? '') ?: (($data['name'] ?? '') ?: (($data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::url($data['image']) }}" class="img-fluid">
        </div>
        <div class="root-full-p nearby-desc">
          <p>
            {!!$data['description']!!}
          </p>
        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 offset-0 offset-sm-0 offset-md-0 offset-lg-1 offset-xl-1">
        <div class="card">
          <div class="card-body">
            <h4 class="title text-center mb-2">Check Availability</h4>
            <div class="row justify-content-center">
              <div class="col-md-12 ">
                  <div class="row">
                      <div class="col-md-12 align-self-center form-group bmd-form-group">
                          <input class="bkf_arrival-input form-control" id="checkin_input" onchange="up_gp_bkforms('bkf')" type="text" placeholder="Arrival">
                          <input class="bkf_core-arrival-input form-control" id="bkf_core-arrival-input" type="hidden">
                      </div>
                      <div class="col-md-12 align-self-center form-group bmd-form-group">
                          <input class="bkf_departure-input form-control" id="checkout_input" onchange="up_gp_bkforms('bkf')" type="text" placeholder="Departure">
                          <input class="bkf_core-departure-input" id="bkf_core-departure-input" type="hidden">
                      </div>
                      <div class="col-md-12 align-self-center form-group bmd-form-group">
                          <input class="bkf_promocode-input form-control" id="promo_input" onchange="up_gp_bkforms('bkf')" ontype="up_gp_bkforms('bkf')" type="text" placeholder="Promo Code">
                      </div>
                      <div class="col-md-12 align-self-center">
                          <button onclick="goto_be(true)" class="bkf_button_handle btn g-btn-primary btn-block" type="button">Book Now</button>
                      </div>
                  </div>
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
<!--   Core JS Files   -->
<script src="{{ asset(config('guestpro.theme').'/js/core/jquery.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/core/popper.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/core/bootstrap-material-design.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/plugins/moment.min.js') }}"></script>
<!--	Plugin for the Datepicker, full documentation here: https://github.com/Eonasdan/bootstrap-datetimepicker -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-datetimepicker.min.js') }}" type="text/javascript"></script>
<!--  Plugin for the Sliders, full documentation here: http://refreshless.com/nouislider/ -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/nouislider.min.js') }}" type="text/javascript"></script>
<!--	Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-tagsinput.min.js') }}"></script>
<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Material Kit: parallax effects, scripts for the example pages etc -->
<script src="{{ asset(config('guestpro.theme').'/js/material-kit.js?v=2.1.1') }}" type="text/javascript"></script>
<script type="text/javascript" src="{{ route('gp_be_config.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/disc/Lightpick-master/lightpick.js?v=0.0.9') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/script.min.js') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/new_be_script.js') }}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(document).ready(function() {
        //init DateTimePickers
        materialKit.initFormExtendedDatetimepickers();
        $('.datepicker').datetimepicker({
          minDate: 0,
            icons: {
                time: "fa fa-clock-o",
                date: "fa fa-calendar",
                up: "fa fa-chevron-up",
                down: "fa fa-chevron-down",
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-screenshot',
                clear: 'fa fa-trash',
                close: 'fa fa-remove'
            },
            format: 'LT'
        });
    });
    $("input.form-control").datepicker({
      minDate: 0  
    });
</script>
@stop