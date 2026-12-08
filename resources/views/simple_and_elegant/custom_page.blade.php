@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
  ])
@section('custom_css')
  <link rel="stylesheet" href="{{ asset('assets/disc/Lightpick-master/css/lightpick.css?v=0.0.9') }}">
@stop
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="section section-header">
  <div class="bg-img w-100 top-section" style="background-image: url('{{ \App\Support\Gambar::url($data['image']) }}');height: 450px !important;"></div>
</div>

<!-- Information -->
<div class="section section-we-do-1 pb-0">
  <div class="container">
    <div class="row mb-5">
      <div class="col-md-7 mb-4">
        <h3 class="mb-3 mt-0">{{$data['title']}}</h3>
        <div class="root-full-p">
          <p>{!! $data['description'] !!}</p>
        </div>
      </div>
      <div class="col-md-3 col-md-offset-2">
        <div class="row section-contact-2">
          <div class="title mb-4">
            <h4 class="mt-0">Check Availabilty</h4>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
          </div>
          <div class="col-md-12 mb-1">
            <div class="form-group">
              <label>Arrival Date</label>
              <input class="sdb_arrival-input form-control" id="sdb_arrival-input" type="text" onchange="up_gp_bkforms('sdb')" placeholder="Arrival">
              <input class="sdb_core-arrival-input" id="sdb_core-arrival-input" type="hidden">
            </div>
          </div>
          <div class="col-md-12 mb-1">
            <div class="form-group">
              <label>Departure Date</label>
              <input class="sdb_departure-input form-control" id="sdb_departure-input" type="text" onchange="up_gp_bkforms('sdb')" placeholder="Departure">
              <input class="sdb_core-departure-input" id="sdb_core-departure-input" type="hidden">
            </div>
          </div>
          <div class="col-md-12 mb-1">
            <div class="form-group">
              <label>Promo Code</label>
              <input class="sdb_promocode-input form-control" id="sdb_promocode-input" type="text" onchange="up_gp_bkforms('sdb')" ontype="up_gp_bkforms('sdb')" placeholder="Promo Code">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <div id="sdb_button_handle">
                  <button class="sdb_button_handle btn btn-black btn-contact w-100" type="button">Book Now</button>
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
@stop