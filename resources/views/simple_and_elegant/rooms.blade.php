@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])

@if($base['general_setting']['use_pop_up_offers'])
  @if($base['general_setting']['pop_up_route_show'] == '*')
    @include(config('guestpro.theme').'._partials.popup',[
      'popup'=>$base['general_setting']
      ])
  @endif
@endif
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="section section-header">
  <div class="bg-img w-100 top-section" style="background-image: url('{{ \App\Support\Gambar::url($data['image']) }}')"></div>
</div>

<!-- All Rooms -->
<div class="section section-we-do-1">
  <div class="container-fluid">
    <div class="row">
      <div class="col-xs-12 col-sm-10 col-md-8 col-lg-8 col-sm-offset-1 col-md-offset-2 col-lg-offset-2">
        <div class="row">
          <div class="title add-animation animation-1 mb-5">
            <h2>{{$data['title']}}</h2>
            <p>{!!($data['description'])!!}</p>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
          </div>
          @foreach($list as $room_data)
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-5">
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 mb-3">
                <img alt="{{ strip_tags(($room_data['title'] ?? '') ?: (($room_data['name'] ?? '') ?: (($room_data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100" src="{{ \App\Support\Gambar::url($room_data['image'][0]['image_url']) }}" style="height:220px;object-fit: cover;">
              </div>
              <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8 root-cut-p root-3-line-p">
                <h3 class="mb-3 mt-0 text-truncate">{{$room_data['name']}}</h3>
                <p>{!!\Illuminate\Support\Str::limit($room_data['description'], $limit = 150, $end = '...')!!}</p>
                <div class="w-100 text-left text-xsm-center mt-3">
                  <a href="#" onclick="goto_be_quick()" class="d-inline-block btn btn-black text-white">
                      Book Now
                  </a>
                  <a href="{{URL::to('/room/'.$room_data['slug'])}}" class="d-inline-block btn p-btn btn-default">
                      Read More
                  </a>
                </div>
              </div>
            </div>
          </div>
          @endForeach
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