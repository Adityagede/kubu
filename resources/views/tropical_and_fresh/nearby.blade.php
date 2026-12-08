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

<!-- nearby list -->
<div class="w-100 section-py">
  <div class="container">
    <div class="row">
      <div class="col-md-8 ml-auto mr-auto text-center">
        <h3 class="title">{{$data['title']}}</h3>
        <p>{!!$data['description']!!}</p>
      </div>
    </div>
    <div class="row justify-content-center">
      @foreach($list as $list_nearby)
      <div class="col-12 col-sm-12 col-md-11 col-lg-10 col-xl-10">
        <div class="card card-plain">
          <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 mb-3 mb-sm-3 mb-md-3 mb-lg-0 mb-xl-0">
              <div class="card-header card-header-image">
                <a href="{{ route('nearby_detail',$list_nearby['slug']) }}">
                  <img alt="{{ strip_tags(($list_nearby['title'] ?? '') ?: (($list_nearby['name'] ?? '') ?: (($list_nearby['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::url($list_nearby['image']) }}">
                </a>
              </div>
              <div class="colored-shadow" style="background-image: url('{{ \App\Support\Gambar::url($list_nearby['image']) }}');opacity:1;"></div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-xl-8">
              <h4 class="card-title mt-0 text-truncate">{{$list_nearby['title']}}</h4>
              <div class="row">
                <div class="col-12 col-sm-12 col-md-7 col-lg-8 col-xl-8 align-self-center">
                  <div class="row no-gutters">
                    <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">
                      <i class="material-icons g-text-primary">
                        place
                      </i>
                    </div>
                    <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">
                      <p class="text-dark ml-1 font-16">{{$list_nearby['address']}}</p>
                    </div>
                  </div>
                  <div class="row no-gutters">
                    <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">
                      <i class="material-icons g-text-primary">
                        explore
                      </i>
                    </div>
                    <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">
                      <p class="text-dark ml-1 font-16">{{$list_nearby['distance']}} from property</p>
                    </div>
                  </div>
                  <!--<div class="row no-gutters">-->
                  <!--  <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">-->
                  <!--    <i class="material-icons g-text-primary">-->
                  <!--      link-->
                  <!--    </i>-->
                  <!--  </div>-->
                  <!--  <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">-->
                  <!--  @if(preg_match('/^(http|https)/' , $list_nearby['website_url']))-->
                  <!--    <a href="{{$list_nearby['website_url']}}" target="_blank"><p class="text-dark ml-1 font-16">{{$list_nearby['website_url']}}</p></a>-->
                  <!--  @else-->
                  <!--    <a href="{{'http://'.$list_nearby['website_url']}}" target="_blank"><p class="text-dark ml-1 font-16">{{'http://'.$list_nearby['website_url']}}</p></a>-->
                  <!--  @endif-->
                  <!--  </div>-->
                  <!--</div>-->
                </div>
                <div class="col-12 col-sm-12 col-md-5 col-lg-4 col-xl-4 align-self-center text-center">
                  <a href="{{$list_nearby['gmaps_url']}}" role="button" class="btn g-btn-secondary">
                    <i class="material-icons mr-1">near_me</i> Get Direction
                  </a>
                  <a href="{{ route('nearby_detail',$list_nearby['slug']) }}" role="button" class="btn g-btn-primary">
                    Read More <i class="material-icons ml-1">arrow_right_alt</i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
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