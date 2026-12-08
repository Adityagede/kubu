@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])

@section('custom_css')

@if($base['general_setting']['use_pop_up_offers'])
  @include(config('guestpro.theme').'._partials.popup',[
      'popup'=>$base['general_setting']
      ])
@endif

@include(config('guestpro.theme').'._partials.css_async', ['href' => \App\Support\Aset::url('assets/disc/Lightpick-master/css/lightpick.css')])
<style type="text/css">
    .root-2-line-p p{
        height: 42px;
    }
    .root-cut-p p:after{
        content: '...';
    }
    .root-cut-p p:not(:first-of-type){
        display: none !important;
    }
</style>
@stop
@section('content')

<!-- slider 2 -->
<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">

  <ol class="carousel-indicators">
    @foreach($data['image_list'] as $slider)
          <li data-target="#carouselExampleIndicators" data-slide-to="{{$loop->index}}" class="{{$loop->index==0?'active':''}}"></li>
    @endforeach
  </ol>
  <div class="carousel-inner" >
           <div class="title-slider desktop">
             <h1>{{$data['title']}}</h1>
             <p>{{$data['sub_title']}}</p>
           </div> 
                @foreach($data['image_list'] as $slider)
                    <div class="item {{$loop->index==0?'active':''}}">
                        @php $uk = \App\Support\Gambar::ukuran($slider['image_url']); @endphp
                        <img src="{{ \App\Support\Gambar::webp($slider['image_url'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($slider['image_url']) }}" sizes="100vw" width="{{ $uk[0] }}" height="{{ $uk[1] }}" {!! $loop->first ? 'fetchpriority="high"' : 'loading="lazy"' !!} alt="{{ strip_tags(($slider['title'] ?? '') ?: (($slider['name'] ?? '') ?: (($slider['caption'] ?? '') ?: ($base['company']['name'] ?? '')))) }}" class="w-100 img-slider-height">
                    </div>
                @endforeach    
  </div>
</div>


<!-- check availabilty -->
<div class="section section-contact-2 check-be" id="contact" style="padding: 0px !important;background-color: #00000000;position: relative;top: -150px">
    <div class="container check-be-container"  style="width:1000px;background-color: #fff">
    <div class="contact-form">
        <div class="row">
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
            <div class="form-group">
            <label for="checkin_input">Check in :</label>
            <input class="bkf_arrival-input form-control be-border" id="checkin_input" type="text" placeholder="Arrival">
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
            <div class="form-group">
            <label for="checkout_input">Check out :</label>
            <input class="bkf_departure-input form-control be-border" id="checkout_input" type="text" placeholder="Departure">
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
            <div class="form-group">
            <label for="promo_input">Promo Code :</label>
            <input class="bkf_promocode-input form-control be-border" id="promo_input" type="text" placeholder="Promo Code">
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
            <div class="form-group" style="margin-top:17px;">
                <div>
                    <button class="bkf_button_handle btn btn-lg btn-black btn-contact w-100" onclick="goto_be()" type="button">Book Now <i class="fa fa-calendar"></i></button>
                </div>
            </div>
        </div>
        </div>
    </div>
    </div>
</div>


<!-- DESCRIPTION & FACILITIES -->
<div class="section section-we-are-1 pt-0 mar-top">
    <div class="text-area py-3 pt-0 mt-0">
        <div class="container">
            <div class="row">
                <div class="{{ $data['facility']['is_show'] ? 'col-lg-8' : 'col-lg-12'}}">
                    <div class="title add-animation animation-1 home-desc text-left pl-2 pr-2">
                        <h2 class="text-uppercase sub-title-home" style="font-size: 15px;">welcome to</h2>
                        <h2 class="pb-2 mt-0 title-home-desc">{{$data['title']}}</h2>
                        <p class="text-left p-home-desc">{!!$data['description']!!}</p>
                    </div>
                </div>
                @if($data['facility']['is_show'])
                <div class="col col-lg-4">
                    <div class="title add-animation animation-1 home-desc pl-2 pr-2">
                        <h2 class="pt-4 pb-1 mt-1">Facilities</h2>
                        <div class="border-bottom add-animation animation-1"></div>
                        <!-- facilities desktop -->
                        <div class="row lg-12 desktop pt-4">
                            @foreach($data['facility']['show_list'] as $facility)
                                <div class="col-xs-4">
                                    <div class="row add-animation animation-1"  style="display: inline-grid;">
                                        <div class="text-brown mb-1">
                                            <img alt="{{ strip_tags(($facility['title'] ?? '') ?: (($facility['name'] ?? '') ?: (($facility['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" width="30" height="30" style="height:auto" loading="lazy" src="{{ \App\Support\Gambar::webp($facility['icon'], 96) }}" >
                                        </div>
                                        <h4 class="mt-0 mb-0 text-center" style="height: 90px;" role="heading" aria-level="3">{{$facility['name']}}</h4>
                                    </div>
                                </div>
                            @endforeach
                            @if($data['facility']['use_view_more_button'])
                            <a href="{{route('facilities')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
                            </div>
                            @endif


                            <!-- facilities mobile -->
                            <div class="row lg-12 mobile pt-2">
                            @foreach($data['facility']['show_list'] as $facility)
                                <div class="col-lg-4 col-xs-6 col-sm-3 col-md-2 col-lg-2 mb-3 pt-4">
                                    <div class="card add-animation animation-1">
                                        <div class="text-brown mb-1">
                                            <img alt="{{ strip_tags(($facility['title'] ?? '') ?: (($facility['name'] ?? '') ?: (($facility['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" width="30" height="30" style="height:auto" loading="lazy" src="{{ \App\Support\Gambar::webp($facility['icon'], 96) }}" >
                                        </div>
                                        <h4 class="mt-0 mb-0" role="heading" aria-level="3">{{$facility['name']}}</h4>
                                    </div>
                                </div>
                            @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>


<!-- ROOM -->
@if($data['rooms']['is_show'])
<div class="section section-we-made-3 room"   style="background-color: #f9f9f9">
    <div class="text-area py-3 room-area"   style="background-color: #f9f9f9">
        <div class="title add-animation animation-1">
            <!-- <p class="sub-room">Accommodation</p> -->
            <h2>{{$data['rooms']['title']}}</h2>
        </div>
    </div>
    <div class="container pb-4">
        @if(count($data['rooms']['show_list'])<=3)
        <div class="row">
        @else  
        <div id="mixedSlider">
        <div class="MS-content">
        @endif
        @foreach($data['rooms']['show_list'] as $room)
            @if(count($data['rooms']['show_list'])==1)
            <div class="col-xs-12 col-sm-6 col-sm-offset-3 col-md-6 col-md-offset-3 col-lg-6 col-lg-offset-3 mb-3">
            @elseif(count($data['rooms']['show_list'])==2)
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 mb-3">
            @elseif(count($data['rooms']['show_list'])==3)
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            @else
            <div class="item">
            @endif
                <div class="add-animation animation-1 pb-5">
                    <a href="{{route('room_detail', $room['slug'])}}">@include(config('guestpro.theme').'._partials.foto', ['src' => $room['image'][0]['image_url'], 'alt' => $room['name'], 'kelas' => 'w-100 bg-img-responsive', 'gaya' => 'height: 319px;object-fit: cover;', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1200px) 50vw, 570px', 'lebar' => [480, 640, 800, 1200]])</a>
                    <div class="pt-4 pb-3 mb-1 text-center pl-3 pr-3 box-rooms">
                    <a href="{{route('room_detail', $room['slug'])}}"><h3 class="mt-0 mb-4">{{$room['name']}}</h3></a>
                    <div class="box-desc-room">{!!\Illuminate\Support\Str::limit($room['description'], $limit = 70, $end = ' ...')!!}</div>
                    <div class="w-100 text-center pb-3">
                        <a href="{{config('guestpro.be_app_url').config('guestpro.be_merchant_code').'/hotel-direct-detail/room_type/room_type/'.$room['id']}}" target="_blank" class="d-inline-block btn btn-black text-white">
                            Book Now
                        </a>
                        <a href="{{route('room_detail', $room['slug'])}}" class="d-inline-block btn p-btn btn-default">
                            Read More<span class="sr-only"> about {{ $room['name'] }}</span>
                        </a>
                    </div>
                    </div>
                </div>
            </div>
        @endforeach
        @if(count($data['rooms']['show_list'])>3)
        </div>
        <div class="MS-controls">
            <button class="MS-left"><i class="fa fa-angle-left" aria-hidden="true"></i></button>
            <button class="MS-right"><i class="fa fa-angle-right" aria-hidden="true"></i></button>
        </div>
        @endif
        </div>
        @if($data['rooms']['use_view_more_button'])
            <div class="w-100 text-center">
                <a href="{{route('rooms')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
            </div>
        @endif
    </div>
    </div>
   </div>
</div>
</div>
</div>
</div>
@endif


<!-- SPECIAL OFFERS -->
@if($data['special_offers']['is_show'])
<div class="section section-we-made-3">
    <div class="text-area py-3 mar-bottom-4">
        <div class="title add-animation animation-1">
            <h2 class="mb-0">{{$data['special_offers']['title']}}</h2>
        </div>
    </div>
    <div class="container">
        <div class="row">
            @foreach($data['special_offers']['show_list'] as $special_offer)
                @if(count($data['special_offers']['show_list'])==1)
                <div class="col-xs-12 col-sm-6 col-sm-offset-3 col-md-6 col-md-offset-3 col-lg-6 col-lg-offset-3">
                @else
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                @endif
                    <div class="add-animation animation-1">
                        <a href="{{route('special_offer_detail',$special_offer['slug'])}}">@include(config('guestpro.theme').'._partials.foto', ['src' => $special_offer['image'], 'alt' => $special_offer['title'], 'kelas' => 'w-100 bg-img-responsive-2', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1200px) 50vw, 570px', 'lebar' => [480, 640, 800, 1200]])</a>
                        <div class="mt-4 px-2 text-center height-special">
                            <a href="{{route('special_offer_detail',$special_offer['slug'])}}"><h3 class="mt-0 mb-2 text-truncate">{{$special_offer['title']}}</h3></a>
                            <p class="small text-brown mb-3"><i class="fa fa-bookmark"></i> {{$special_offer['sub_title']}}</p>
                            <div class="root-cut-p root-2-line-p">
                                {!!\Illuminate\Support\Str::limit($special_offer['description'], $limit = 150, $end = '...')!!}
                            </div>
                            <div class="w-100 text-center mt-3">
                                <a href="{{$special_offer['booking_link']}}" target="_blank" class="d-inline-block btn btn-black text-white">
                                    Book Now
                                </a>
                                <a href="{{route('special_offer_detail',$special_offer['slug'])}}" class="d-inline-block btn p-btn btn-default">
                                    Read More<span class="sr-only"> about {{ $special_offer['title'] }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
        @if($data['special_offers']['use_view_more_button'])
            <div class="w-100 text-center">
                <a href="{{route('special_offer')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
            </div>
        @endif
    </div>
</div>
@endif


<!-- NEWS & EVENTS -->
@if($data['news_and_events']['is_show'])
<div class="section section-we-made-3">
    <div class="text-area p-0 mar-bottom-4">
        <div class="title add-animation animation-1">
            <h2>{{$data['news_and_events']['title']}}</h2>
        </div>
    </div>
    <div class="container">
    <div class="row">
        @foreach($data['news_and_events']['show_list'] as $data_news_and_event)
            @if(count($data['news_and_events']['show_list'])==1)
            <div class="col-xs-12 col-sm-6 col-sm-offset-3 col-md-6 col-md-offset-3 col-lg-6 col-lg-offset-3">
            @elseif(count($data['news_and_events']['show_list'])==2)
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
            @else
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
            @endif
                <div class="add-animation animation-1">
                    <a href="{{route('news_and_event_detail',$data_news_and_event['slug'])}}">@include(config('guestpro.theme').'._partials.foto', ['src' => $data_news_and_event['image'], 'alt' => $data_news_and_event['title'], 'kelas' => 'w-100 bg-img-responsive-2', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1200px) 50vw, 570px', 'lebar' => [480, 640, 800, 1200]])</a>
                    <!-- <p class="sub-room text-center" style="margin-bottom: -20px;"> -->
                    <div class="mt-4 pb-0 text-center root-cut-p root-2-line-p">
                        <a href="{{route('news_and_event_detail',$data_news_and_event['slug'])}}"><h3 class="m-0 p-0 text-truncate">{{$data_news_and_event['title']}}</h3></a>
                        <div class="root-cut-p root-2-line-p">
                            {!!\Illuminate\Support\Str::limit($data_news_and_event['description'], $limit = 150, $end = '...')!!}
                        </div>
                        <div class="w-100 mt-3">
                            <a href="{{route('news_and_event_detail',$data_news_and_event['slug'])}}" class="btn p-btn btn-default">
                                Read More<span class="sr-only"> about {{ $data_news_and_event['title'] }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        
    </div>
    @if($data['news_and_events']['use_view_more_button'])
        <div class="w-100 text-center">
            <a href="{{route('special_offer')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
        </div>
    @endif
    </div>
</div>
</div>
</div>
@endif


<!-- NEARBY -->
@if($data['nearby']['is_show'])
<div class="section section-we-made-3">
    <div class="text-area py-3 home-nearby">
        <div class="title add-animation animation-1">
            <h2>{{$data['nearby']['title']}}</h2>
        </div>
    </div>
    <div class="container">
    <div class="row">
        @foreach($data['nearby']['show_list'] as $data_nearby)
            @if(count($data['nearby']['show_list'])==1)
            <div class="col-xs-12 col-sm-6 col-sm-offset-3 col-md-6 col-md-offset-3 col-lg-6 col-lg-offset-3">
            @elseif(count($data['nearby']['show_list'])==2)
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
            @else
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
            @endif
                <div class="add-animation animation-1">
                    <a href="{{route('nearby_detail',$data_nearby['slug'])}}">@include(config('guestpro.theme').'._partials.foto', ['src' => $data_nearby['image'], 'alt' => $data_nearby['title'], 'kelas' => 'w-100 bg-img-responsive', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1200px) 50vw, 570px', 'lebar' => [480, 640, 800, 1200]])</a>
                    <div class="mt-4 px-2">
                    <h3 class="mt-0 mb-2 text-truncate"><a class="p-0" href="{{route('nearby_detail',$data_nearby['slug'])}}">{{$data_nearby['title']}}</a></h3>
                    <div class="w-100 py-2 height-nearby-home">
                        <div class="row mb-1">
                        <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-map-marker text-brown ml-2"></i>
                        </div>
                        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            <p class="small">{{$data_nearby['address']}}</p>
                        </div>
                        </div>
                        <div class="row mb-1">
                        <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-compass text-brown ml-2"></i>
                        </div>
                        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            <p class="small">{{$data_nearby['distance']}} from property</p>
                        </div>
                        </div>
                        <div class="row">
                        <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-link text-brown ml-2"></i>
                        </div>
                        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            @if(preg_match('/^(http|https)/' , $data_nearby['website_url']))
                                <a href="{{$data_nearby['website_url']}}" style="padding:0;" target="_blank"><p class="small text-brown">Website</p></a>
                            @else
                                <a href="{{'http://'.$data_nearby['website_url']}}" style="padding:0;" target="_blank"><p class="small text-brown">Website</p></a>
                            @endif
                        </div>
                        </div>
                    </div>
                    <div class="w-100 text-center">
                        <a href="{{$data_nearby['gmaps_url']}}" class="d-inline-block btn btn-black text-white">
                            Get Direction
                        </a>
                        <a href="{{route('nearby_detail',$data_nearby['slug'])}}" class="d-inline-block btn p-btn btn-default">
                            Read More<span class="sr-only"> about {{ $data_nearby['title'] }}</span>
                        </a>
                    </div>
                    </div>
                </div>
            </div>
        @endforeach
        @if($data['nearby']['use_view_more_button'])
            <div class="w-100 text-center">
                <a href="{{route('nearby')}}" role="button" class="btn btn-sm g-btn-primary mt-5">View More</a>
            </div>
        @endif
    </div>
    </div>
</div>
</div>
</div>
@endif


<!-- MAP & CONTACT -->
<div class="section section-contact-3">
    <div class="contact-container">
        <div class="address-container add-animation-stopped animation-1 hidden-xs">
            <div class="address">
                <h4 role="heading" aria-level="3">Where to meet ?</h4>
                <p class="text-gray">
                    {{$base['company']['address']}}
                </p>
                <h4 role="heading" aria-level="3">Phone</h4>
                <p class="text-gray">{{$base['company']['phone']}}</p>
                <h4 role="heading" aria-level="3">By the old way</h4>
                <a href="mailto:{{$base['company']['email']}}">
                    <p class="text-gray">{{$base['company']['email']}}</p>
                </a>
            </div>
        </div>
        <div class="map">
            <div id="contactUsMap" class="big-map">
                <iframe class="w-100" title="Map" loading="lazy" src="{{ ($base['company']['location_embed_map'] ?? '') ?: (($base['general_setting']['google_maps_url'] ?? '') ?: ((!empty($base['company']['latitude']) && !empty($base['company']['longitude'])) ? 'https://maps.google.com/maps?q='.$base['company']['latitude'].','.$base['company']['longitude'].'&z=15&output=embed' : '')) }}" height="570" frameborder="0" style="border:0" allowfullscreen></iframe>
                <!-- <iframe class="w-100" src="{{'https://maps.google.com/maps?q='.$base['company']['latitude'].','.$base['company']['longitude'].'&z=15&output=embed'}}" height="570" frameborder="0" style="border:0" allowfullscreen></iframe> -->
            </div>
        </div>
    </div>
</div>


@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip', ['kalender' => true, 'slider_kamar' => true])
@stop
