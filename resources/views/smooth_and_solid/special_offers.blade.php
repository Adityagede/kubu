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


<!-- All Special Offers -->
<div class="section section-we-do-1">
  <div class="container">
    <div class="title add-animation animation-1 mb-5 border-bottom-2">
            <h2>{{$data['title']}}</h2>
            <p>{!!($data['description'])!!}</p>
    </div>
          @foreach($list as $list_special_offer)
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 pb-4 pt-4" style="border-bottom: 2px solid #eee;z-index: 9;">
            <div class="row">
              <div class="col col-lg-4 pl-0 pr-0">
                <p class="sub-room-1"></p>
                <h3 class="mb-1 mt-0 text-truncate sub-room-1">{{$list_special_offer['title']}}</h3>
                <p class="small text-brown mb-0"><i class="fa fa-bookmark"></i> {{$list_special_offer['sub_title']}}</p>
                  <div class="col-lg-8 pb-2 pt-4 mobile">
                    <img alt="{{ strip_tags(($list_special_offer['title'] ?? '') ?: (($list_special_offer['name'] ?? '') ?: (($list_special_offer['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100 img-responsive mobile" src="{{ \App\Support\Gambar::webp($list_special_offer['image'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($list_special_offer['image']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" width="750" height="499" style="object-fit: cover !important;height: 199px !important;width: 750px !important;">
                  </div>
                  <br>
                  <div class="desc-content pt-0 mt-0">
                   <p>{!!\Illuminate\Support\Str::limit($list_special_offer['description'], $limit = 150, $end = '...')!!}</p>
                 </div>
                <div class="w-100 text-left text-xsm-center mt-5">
                  <a href="{{$list_special_offer['booking_link']}}" target="_blank" class="d-inline-block btn btn-black text-white">
                      Book Now
                  </a>
                  <a href="{{route('special_offer_detail',$list_special_offer['slug'])}}" class="d-inline-block btn p-btn btn-default">
                      Read More<span class="sr-only"> about {{ $list_special_offer['title'] }}</span>
                  </a>
                </div>
              </div>
              <div class="col-xs-12 col-sm-12 col-lg-8 root-cut-p root-3-line-p d-inline-block desktop">
                <img alt="{{ strip_tags(($list_special_offer['title'] ?? '') ?: (($list_special_offer['name'] ?? '') ?: (($list_special_offer['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100 img-responsive" src="{{ \App\Support\Gambar::webp($list_special_offer['image'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($list_special_offer['image']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" width="750" height="499" style="object-fit: cover !important;height: 499px !important;width: 750px !important;">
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
