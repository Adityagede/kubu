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
<div class="w-100 d-block bg-img" style="background-image:url('{{ \App\Support\Gambar::url($data['image']) }}');height:450px;"></div>

<!-- info -->
<div class="w-100 section-py">
  <div class="container">
    <div class="row">
      <div class="col-12 col-sm-12 col-md-8 col-lg-7 col-xl-7 root-full-p">
        <h3 class="title mb-2">{{$data['title']}}</h3>
        <p class="description text-danger mb-4"><i class="material-icons mr-1 align-middle font-16" style="margin-bottom:3px;">calendar_today</i>{{date_format(date_create($data['created_at']),'d F Y')}}</p>
        <div class="w-100 d-table mb-3">
          <img alt="{{ strip_tags(($data['title'] ?? '') ?: (($data['name'] ?? '') ?: (($data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::url($data['image']) }}" class="img-fluid">
        </div>
        <p>
          {!!$data['description']!!}
        </p>
        <div class="w-100 my-2">
          <h5 class="title mb-2">Share This :</h5>
          <ul class="social-buttons list-unstyled">
            <li class="mx-1 d-inline-block">
              <a href="http://www.facebook.com/sharer/sharer.php?u={{route('news_and_event_detail',$data['slug'])}}" class="btn btn-round btn-just-icon btn-facebook" data-toggle="tooltip" data-placement="top" title="Facebook">
                <i class="fa fa-facebook"></i>
              </a>
            </li>
            <li class="mx-1 d-inline-block">
              <a href="http://twitter.com/share?url={{route('news_and_event_detail',$data['slug'])}}&text={{$data['title']}}" class="btn btn-round btn-just-icon btn-twitter" data-toggle="tooltip" data-placement="top" title="Twitter">
                <i class="fa fa-twitter"></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 offset-0 offset-sm-0 offset-md-0 offset-lg-1 offset-xl-1">
        <div class="card mb-5">
          <div class="card-body">
            <h4 class="title text-center mb-2">Check Availability</h4>
            <div class="form-group bmd-form-group">
            <input class="sdb_arrival-input form-control" id="sdb_arrival-input" type="text" onchange="up_gp_bkforms('sdb')" placeholder="Arrival">
            <input class="sdb_core-arrival-input" id="sdb_core-arrival-input" type="hidden">
            </div>
            <div class="form-group bmd-form-group">
            <input class="sdb_departure-input form-control" id="sdb_departure-input" type="text" onchange="up_gp_bkforms('sdb')" placeholder="Departure">
            <input class="sdb_core-departure-input" id="sdb_core-departure-input" type="hidden">
            </div>
            <div class="form-group bmd-form-group">
            <input class="sdb_promocode-input form-control" id="sdb_promocode-input" type="text" onchange="up_gp_bkforms('sdb')" ontype="up_gp_bkforms('sdb')" placeholder="Promo Code">
            </div>
            <div id="sdb_button_handle">
                <button class="sdb_button_handle btn g-btn-primary btn-block" type="button">Book Now</button>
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
<!--	Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-tagsinput.min.js') }}"></script>
<!--	Plugin for Select, full documentation here: http://silviomoreto.github.io/bootstrap-select -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-selectpicker.min.js') }}" type="text/javascript"></script>
<!--	Plugin for Fileupload, full documentation here: http://www.jasny.net/bootstrap/javascript/#fileinput -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/jasny-bootstrap.min.js') }}" type="text/javascript"></script>
<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Material Kit: parallax effects, scripts for the example pages etc -->
<script src="{{ asset(config('guestpro.theme').'/js/material-kit.js?v=2.1.1') }}" type="text/javascript"></script>
<script type="text/javascript" src="{{ route('gp_be_config.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/disc/Lightpick-master/lightpick.js?v=0.0.9') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/script.min.js') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/new_be_script.js') }}"></script>
@stop