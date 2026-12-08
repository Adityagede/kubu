@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
@if($base['general_setting']['use_pop_up_offers'])
  @if($base['general_setting']['pop_up_route_show'] == '*')
    @include(config('guestpro.theme').'._partials.popup',[
      'popup'=>$base['general_setting']
      ])
  @endif
@endif
<!-- top section -->
<div class="w-100 d-block bg-img" style="background-image:url('{{ \App\Support\Gambar::url($data['image']) }}');height:300px;"></div>

<!-- special offers list -->
<div class="w-100 section-py">
  <div class="container">
    <div class="row">
      <div class="col-md-8 ml-auto mr-auto text-center">
        <h3 class="title">{{$data['title']}}</h3>
        <p>{!!($data['description'])!!}</p>
      </div>
    </div>
    <div class="row justify-content-center">
      <!-- item -->
      @foreach($list as $list_special_offer)
      <div class="col-12 col-sm-12 col-md-11 col-lg-10 col-xl-10">
        <div class="card card-plain">
          <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 mb-3 mb-sm-3 mb-md-3 mb-lg-0 mb-xl-0">
              <div class="card-header card-header-image">
                <a href="{{route('special_offer_detail',$list_special_offer['slug'])}}">
                  <img alt="{{ strip_tags(($list_special_offer['title'] ?? '') ?: (($list_special_offer['name'] ?? '') ?: (($list_special_offer['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="bg-img" src="{{ \App\Support\Gambar::url($list_special_offer['image']) }}">
                </a>
              </div>
              <div class="colored-shadow bg-img" style="background-image: url('{{ \App\Support\Gambar::url($list_special_offer['image']) }}');opacity:1;"></div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-xl-8 root-cut-p root-3-line-p">
              <h4 class="card-title mt-0 text-truncate">{{$list_special_offer['title']}}</h4>
              <h6 class="card-category g-text-tertiary"><i class="material-icons" style="margin-left: -4px !important;">turned_in</i> {{$list_special_offer['sub_title']}}</h6>
               {!!\Illuminate\Support\Str::limit($list_special_offer['description'], $limit = 150, $end = '...')!!}  
              <div class="w-100 d-inline-box align-middle text-center text-sm-center text-md-center text-lg-right text-xl-right">
                <a href="#" onclick="goto_be_quick()" role="button" class="btn g-btn-secondary mx-1">
                  <i class="material-icons mr-1">calendar_today</i> Book Now
                </a>
                <a href="{{route('special_offer_detail',$list_special_offer['slug'])}}" role="button" class="btn g-btn-primary mx-1">
                  Read More <i class="material-icons ml-1">arrow_right_alt</i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endForeach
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
@stop