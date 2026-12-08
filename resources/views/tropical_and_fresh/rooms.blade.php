@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])
    @section('custom_css')

@if($base['general_setting']['use_pop_up_offers'])
  @if($base['general_setting']['pop_up_route_show'] == '*')
    @include(config('guestpro.theme').'._partials.popup',[
      'popup'=>$base['general_setting']
      ])
  @endif
@endif
  <link rel="stylesheet" href="{{ asset('assets/disc/Lightpick-master/css/lightpick.css?v=0.0.9') }}">
@stop
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="w-100 d-block bg-img" style="background-image:url('{{ \App\Support\Gambar::url($data['image']) }}');height:300px;"></div>

<!-- room list -->
<div class="w-100 section-py">
  <div class="container">
    <div class="row">
      <div class="col-md-8 ml-auto mr-auto text-center">
        <h3 class="title">{{$data['title']}}</h3>
        <p>{!!$data['description']!!}</p>
      </div>
    </div>
    <div class="row">
      <div class="col-12 col-sm-12 col-md-7 col-lg-8 col-xl-8">
        <!-- room 1 -->
        @foreach($list as $room_data)
        <div class="card card-blog card-plain">
          <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 mb-3 mb-sm-3 mb-md-3 mb-lg-0 mb-xl-0">
              <div class="card-header card-header-image">
                <a href="#">
                  <img alt="{{ strip_tags(($room_data['title'] ?? '') ?: (($room_data['name'] ?? '') ?: (($room_data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::url($room_data['image'][0]['image_url']) }}">
                </a>
              </div>
              <div class="colored-shadow" style="background-image: url('{{ \App\Support\Gambar::url($room_data['image'][0]['image_url']) }}');opacity:1;"></div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-xl-8 root-cut-p room-desc root-4-line-p">
              <h4 class="card-title mt-0 text-truncate">{{$room_data['name']}}</h4>
              {!!\Illuminate\Support\Str::limit($room_data['description'], $limit = 150, $end = '...')!!}
              <div class="align-middle">
                <a href="#" onclick="goto_be_quick()" role="button" class="btn g-btn-secondary mx-1">
                  <i class="material-icons mr-1">calendar_today</i> Book Now
                </a>
                <a href="{{URL::to('/room/'.$room_data['slug'])}}" role="button" class="btn g-btn-primary mx-1">
                  Read More <i class="material-icons ml-1">arrow_right_alt</i>
                </a>
              </div>
            </div>
          </div>
        </div>
        @endForeach

      </div>
      <div class="col-12 col-sm-12 col-md-5 col-lg-4 col-xl-4">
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
<!--<script type="text/javascript" src="{{ route('gp_be_config.js') }}"></script>-->
<script type="text/javascript" src="{{ asset('assets/disc/Lightpick-master/lightpick.js?v=0.0.9') }}"></script>
<!--<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/script.min.js') }}"></script>-->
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
