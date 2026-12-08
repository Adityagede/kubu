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
            <p>{!!\Illuminate\Support\Str::limit($data['description'], $limit = 9999)!!}</p>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
          </div>
          @foreach($list as $list_data)
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-5">
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 mb-3">
                  <img alt="{{ strip_tags(($list_data['title'] ?? '') ?: (($list_data['name'] ?? '') ?: (($list_data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100" src="{{ \App\Support\Gambar::url($list_data['image']) }}">
                </div>
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8 root-cut-p root-3-line-p">
                  <h3 class="mb-3 mt-0 text-truncate">{{$list_data['title']}}</h3>
                  <h6 class="mb-3 mt-0 text-truncate {{$list_data['page_type']=='NEWS'?'text-info':'text-danger'}}">{{$list_data['page_type']}}</h6>
                  <p>{!!\Illuminate\Support\Str::limit($list_data['description'], $limit = 150, $end = '...')!!}</p>
                  <div class="w-100 text-right mt-3">
                    <a href="{{route('news_and_event_detail',$list_data['slug'])}}" class="d-inline-block btn p-btn btn-default">
                        Read More
                    </a>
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
<script src="{{ asset(config('guestpro.theme').'/js/bootstrap.js') }}" type="text/javascript"></script>
<!--   file for adding vertical points where we activate the elements animation   -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/jquery.waypoints.min.js') }}"></script>
<!--  js library for devices recognition -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/modernizr.js') }}"></script>
<!--   file where we handle all the script from the Rubik page   -->
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/rubick.min.js') }}"></script>
@stop