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
<div class="section section-header">
  <div class="bg-img w-100 top-section" style="background-image: url('{{ \App\Support\Gambar::url($data['image']) }}')"></div>
</div>

<!-- All Rooms -->
<div class="section section-we-do-1">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8 col-md-offset-2">
        <div class="row">
          <div class="title add-animation animation-1 mb-5">
            <h2>{{$data['title']}}</h2>
            <p class="">{!!\Illuminate\Support\Str::limit($data['description'], $limit = 9999)!!}</p>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
          </div>
          @foreach($list as $list_nearby)
            <div class="col-md-12 mb-5">
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 mb-3">
                  <img alt="{{ strip_tags(($list_nearby['title'] ?? '') ?: (($list_nearby['name'] ?? '') ?: (($list_nearby['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100" src="{{ \App\Support\Gambar::url($list_nearby['image']) }}">
                </div>
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8 root-cut-p root-3-line-p">
                  <div class="w-100">
                    <div class="row">
                      <div class="col-xs-12 col-sm-8 col-md-8 col-lg-8">
                        <div class="row mb-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <h3 class="my-0 text-truncate">{{$list_nearby['title']}}</h3>
                          </div>
                        </div>
                        <div class="row mb-1">
                          <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-map-marker text-brown ml-2"></i>
                          </div>
                          <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            <p class="small">{{$list_nearby['address']}}</p>
                          </div>
                        </div>
                        <div class="row mb-1">
                          <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-compass text-brown ml-2"></i>
                          </div>
                          <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            <p class="small">{{$list_nearby['distance']}} from property</p>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-link text-brown ml-2"></i>
                          </div>
                          <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            @if(preg_match('/^(http|https)/' , $list_nearby['website_url']))
                              <a href="{{$list_nearby['website_url']}}" target="_blank"><p class="small">{{$list_nearby['website_url']}}</p></a>
                            @else
                              <a href="{{'http://'.$list_nearby['website_url']}}" target="_blank"><p class="small">{{'http://'.$list_nearby['website_url']}}</p></a>
                            @endif
                          </div>
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 text-center">
                        <a href="{{$list_nearby['gmaps_url']}}" class="btn btn-black text-white mb-2 mt-4" style="padding: 16px 25px !important;">
                            Get Direction
                        </a>
                        <a href="{{ route('nearby_detail',$list_nearby['slug']) }}" class="btn p-btn mb-0 mt-3 btn-default">
                            Read More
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



<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/multislider.min.js') }}"></script>

@stop