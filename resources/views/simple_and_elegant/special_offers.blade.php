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

<!-- All Special Offers -->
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
          @foreach($list as $list_special_offer)
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-5">
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 mb-3">
                <img alt="{{ strip_tags(($list_special_offer['title'] ?? '') ?: (($list_special_offer['name'] ?? '') ?: (($list_special_offer['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100" src="{{ \App\Support\Gambar::url($list_special_offer['image']) }}">
              </div>
              <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                <h3 class="mt-0 mb-2 text-truncate">{{$list_special_offer['title']}}</h3>
                <p class="small text-brown mb-2"><i class="fa fa-bookmark"></i> {{$list_special_offer['sub_title']}}</p>
                <div class="root-cut-p root-2-line-p">
                  <p>{!!\Illuminate\Support\Str::limit($list_special_offer['description'], $limit = 150, $end = '...')!!}</p>
                </div>
                <div class="w-10 mt-3">
                  <a href="#" onclick="goto_be_quick()" class="d-inline-block btn btn-black text-white">
                      Book Now
                  </a>
                  <a href="{{route('special_offer_detail',$list_special_offer['slug'])}}" class="d-inline-block btn p-btn btn-default">
                      Read More
                  </a>
                </div>
              </div>
            </div>
          </div>
          @endForeach
        </div>

        <!-- pagination -->
       
      </div>
    </div>
  </div>
</div>
@stop
@section('custom_js')
<!--   core js files    -->
<script src="{{ asset(config('guestpro.theme').'/js/jquery-1.11.2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/bootstrap.js') }}" type="text/javascript"></script>
<!--   file for adding vertical points where we activate the elements animation   -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/jquery.waypoints.min.js') }}"></script>
<!--  js library for devices recognition -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/modernizr.js') }}"></script>
<!--   file where we handle all the script from the Rubik page   -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/rubick.min.js') }}"></script>

<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/new_be_script.js') }}"></script>
@stop