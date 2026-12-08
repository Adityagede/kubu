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

<!-- All Rooms -->
<div class="section section-we-do-1">
  <div class="container">
    
          <div class="section container row border-bottom-2 pad-top-4">
              <div class="col-lg-6"><div class="add-animation animation-1"><h2 class="pad-top-4 pb-4">{{$data['title']}}</h2></div></div>
              <div class="col-lg-6"><div class="add-animation animation-1"><p>{!!\Illuminate\Support\Str::limit($data['description'], $limit = 9999)!!}</p></div></div>
          </div>
          @foreach($list as $list_data)
             <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 pb-4 pt-4" style="border-bottom: 2px solid #eee;z-index: 9">
            <div class="row">
              <div class="col col-lg-4 pl-0 pr-0">
                <p class="sub-room-1">{{$list_data['page_type']}}</p>
                <h3 class="mb-0 mt-0 text-truncate sub-room-1">{{$list_data['title']}}</h3>
                  <div class="col-lg-8 pb-2 pt-4 mobile">
                    <img alt="{{ strip_tags(($list_data['title'] ?? '') ?: (($list_data['name'] ?? '') ?: (($list_data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100 img-responsive mobile" src="{{ \App\Support\Gambar::webp($list_data['image'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($list_data['image']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" width="750" height="499" style="object-fit: cover !important;height: 199px !important;width: 750px !important;">
                  </div>
                  <br>
                  <div class="desc-content">
                <p style="display: block;">{!!\Illuminate\Support\Str::limit($list_data['description'], $limit = 70, $end = ' [...]')!!}</p>
              </div>
                <div class="w-100 text-left text-xsm-center mt-5">
                  <a href="{{route('news_and_event_detail',$list_data['slug'])}}" class="d-inline-block btn p-btn btn-default">
                      Read More<span class="sr-only"> about {{ $list_data['title'] }}</span>
                  </a>
                </div>
              </div>
              <div class="col-xs-12 col-sm-12 col-lg-8 root-3-line-p d-inline-block desktop">
                <img alt="{{ strip_tags(($list_data['title'] ?? '') ?: (($list_data['name'] ?? '') ?: (($list_data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100 img-responsive" src="{{ \App\Support\Gambar::webp($list_data['image'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($list_data['image']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" width="750" height="499" style="object-fit: cover !important;height: 499px !important;width: 750px !important;">
              </div>
            </div>
          </div>
          @endforeach
      
      
  </div>
</div>
@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip')
@stop
