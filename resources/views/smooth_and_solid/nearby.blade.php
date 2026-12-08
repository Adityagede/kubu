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
  @include(config('guestpro.theme').'._partials.foto', ['src' => $data['image'], 'alt' => $data['title'] ?? '', 'kelas' => 'w-100 top-section', 'prioritas' => true])
</div>



<!-- nearby list -->
<div class="section section-we-do-1">
  <div class="container">
            <div class="container border-bottom-2 pad-bottom-4 text-center pb-4">
              <div class="add-animation animation-1"><h2 class="">{{$data['title']}}</h2></div>
              <div class="add-animation animation-1"><p class="">{!!\Illuminate\Support\Str::limit($data['description'], $limit = 9999)!!}</p></div>
          </div>

          @foreach($list as $list_nearby)
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 pb-4 pt-4" style="border-bottom: 2px solid #eee">
            <div class="row">
              <div class="col col-lg-4 pl-0 pr-0">
                <p class="sub-room-1">NEARBY</p>
                <h3 class="mb-0 mt-0 text-truncate sub-room-1">{{$list_nearby['title']}}</h3>
                  <div class="col-lg-8 pb-2 pt-4 mobile">
                    <img alt="{{ strip_tags(($list_nearby['title'] ?? '') ?: (($list_nearby['name'] ?? '') ?: (($list_nearby['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100 img-responsive mobile" src="{{ \App\Support\Gambar::webp($list_nearby['image'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($list_nearby['image']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" width="750" height="499" style="object-fit: cover !important;height: 199px !important;width: 750px !important;">
                  </div>
                  <br>
                  <div class="row mb-1 margin-nearby">
                          <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-map-marker text-brown ml-2"></i>
                          </div>
                          <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            <p class="small">{{$list_nearby['address']}}</p>
                          </div>
                  </div>

                  <div class="row mb-1 margin-nearby">
                          <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-compass text-brown ml-2"></i>
                          </div>
                          <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            <p class="small">{{$list_nearby['distance']}} from property</p>
                          </div>
                  </div>

                  <div class="row margin-nearby">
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

  
                <div class="w-100 text-left text-xsm-center mt-5">
                  <a href="{{$list_nearby['gmaps_url']}}" class="btn btn-black text-white" style="padding:17px 21px !important">Get Direction</a>
                  <a href="{{ route('nearby_detail',$list_nearby['slug']) }}" class="d-inline-block btn p-btn btn-default">
                      Read More<span class="sr-only"> about {{ $list_nearby['title'] }}</span>
                  </a>
                </div>
              </div>
              <div class="col-xs-12 col-sm-12 col-lg-8 root-cut-p root-3-line-p h-100 d-inline-block desktop">
                <img alt="{{ strip_tags(($list_nearby['title'] ?? '') ?: (($list_nearby['name'] ?? '') ?: (($list_nearby['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100 img-responsive" src="{{ \App\Support\Gambar::webp($list_nearby['image'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($list_nearby['image']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" width="750" height="499" style="object-fit: cover !important;height: 499px !important;width: 750px !important;">
              </div>
            </div>
          </div>
          @endForeach
        
  </div>
</div>




@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip')
@stop
