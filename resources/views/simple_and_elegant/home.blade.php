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
<link rel="stylesheet" href="{{ asset('assets/disc/Lightpick-master/css/lightpick.css?v=0.0.9') }}">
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
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- slider -->
<div class="section section-we-are-2 py-0" style="z-index: 0 !important;">
    <div id="carousel">
        <div id="section-we-are-2" class="carousel slide add-animation-stopped add-animation-stopped-1" data-interval="20000">
            <!-- Wrapper for slides -->
            <div class="carousel-inner pattern-image animate">
                @foreach($data['image_list'] as $slider)
                    <div class="item {{$loop->index==0?'active':''}}">
                        <img alt="{{ strip_tags(($slider['title'] ?? '') ?: (($slider['name'] ?? '') ?: (($slider['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::url($slider['image_url']) }}" alt="Slide {{$loop->index}}" class="full-image" style="height:780px;object-fit:cover;">
                    </div>
                @endforeach
            </div>
            <!-- Controls -->
            <a class="left carousel-control" href="#section-we-are-2" data-slide="prev"><span class="fa fa-angle-left"></span></a>      
            <a class="right carousel-control" href="#section-we-are-2" data-slide="next"><span class="fa fa-angle-right"></span></a>         
        </div>
    </div>
    <a href="" data-scroll="true" data-id="#contact" class="scroll-arrow hidden-xs hidden-sm">
        <i class="fa fa-angle-down"></i>
    </a>
</div>

<!-- check availabilty -->
<div class="section section-contact-2" id="contact" style="padding: 0px !important;background-color: #f8f9fa;">
    <div class="container">
    <div class="contact-form">
        <div class="row">
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
            <div class="form-group add-animation animation-1">
            <label>Arrival Date</label>
            <input class="bkf_arrival-input form-control be-border" id="checkin_input" type="text" placeholder="Arrival">
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
            <div class="form-group add-animation animation-1">
            <label>Departure Date</label>
            <input class="bkf_departure-input form-control be-border" id="checkout_input" type="text" placeholder="Departure">
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
            <div class="form-group add-animation animation-1">
            <label>Promo Code</label>
            <input class="bkf_promocode-input form-control be-border" id="promo_input" type="text" placeholder="Promo Code">
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
            <div class="form-group add-animation animation-1" style="margin-top:17px;">
            <button class="bkf_button_handle btn btn-lg btn-black btn-contact w-100" onclick="goto_be()" type="button">Book Now <i class="fa fa-calendar"></i></button>
            </div>
        </div>
        </div>
    </div>
    </div>
</div>

<!-- description -->
<div class="section section-we-are-1">
    <div class="text-area py-3">
        <div class="container">
            <div class="row">
                <div class="title add-animation animation-1 home-desc">
                    <h2 style="text-transform: none;">{{$data['title']}}</h2>
                    <div class="separator-container">
                        <div class="separator line-separator">✻</div>
                    </div>
                    <p>{!!$data['description']!!}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- facilities -->
@if($data['facility']['is_show'])
<div class="section section-we-do-2">
    <div class="container">
    <div class="row text-center">
        <div class="title add-animation animation-1 mb-5">
        <h2>Facilities</h2>
        <div class="separator-container">
            <div class="separator line-separator">✻</div>
        </div>
        </div>
        <div class="row" style="display:flex;">
        @foreach($data['facility']['show_list'] as $facility)
            <div class="col-xs-6 col-sm-3 col-md-2 col-lg-2 mb-3">
                <div class="card add-animation animation-1">
                    <div class="text-brown mb-1">
                     <img alt="{{ strip_tags(($facility['title'] ?? '') ?: (($facility['name'] ?? '') ?: (($facility['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" width="30" src="{{$facility['icon']}}" >
                    </div>
                    <h4 class="mt-0 mb-0">{{$facility['name']}}</h4>
                </div>
            </div>
        @endforeach
        </div>
        @if($data['facility']['use_view_more_button'])
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center mt-2">
        <div class="separator-container mt-0 mb-2">
            <div class="separator line-separator">✻</div>
        </div>
        <a href="{{route('facilities')}}" class="d-inline-block btn btn-simple btn-brown">
            View More
        </a>
        </div>
        @endif
    </div>
    </div>
</div>
@endif

<!-- room -->
@if($data['rooms']['is_show'])
<div class="section section-we-made-3">
      <div class="text-area py-3">
          <div class="title add-animation animation-1">
              <h2>{{$data['rooms']['title']}}</h2>
              <div class="separator-container">
                  <div class="separator line-separator">✻</div>
              </div>
          </div>
      </div>
      @if(count($data['rooms']['show_list'])<=3)
      <div class="container">
        <div class="row">
        @foreach($data['rooms']['show_list'] as $room)
            @if(count($data['rooms']['show_list'])==1)
            <div class="col-xs-12 col-sm-6 col-sm-offset-3 col-md-6 col-md-offset-3 col-lg-6 col-lg-offset-3 mb-3">
            @elseif(count($data['rooms']['show_list'])==2)
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 mb-3">
            @else
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            @endif
                <div class="add-animation animation-1">
                    <div class="w-100 bg-img bg-img-responsive" style="background-image: url({{ \App\Support\Gambar::url($room['image'][0]['image_url']) }});"></div>
                    <div class="mt-4 text-center">
                    <h3 class="mt-0 mb-3">{{$room['name']}}</h3>
                    <a href="{{route('room_detail', $room['slug'])}}" class="btn btn-default">
                        Read More
                    </a>
                    </div>
                </div>
            </div>
        @endforeach
       
       </div>
    </div>
    @else

    <div class="container">
        <div id="mixedSlider">
            <div class="MS-content">
            
            @foreach($data['rooms']['show_list'] as $room)
            
            <div class="item">
              <div class="add-animation animation-1 animate">
                <div class="w-100 bg-img bg-img-responsive" style="background-image: url({{ \App\Support\Gambar::url($room['image'][0]['image_url']) }});"></div>
                <div class="mt-4 text-center">
                  <h3 class="mt-0 mb-3">{{$room['name']}}</h3>
                  <a href="{{route('room_detail', $room['slug'])}}" class="btn btn-default">
                     Read More
                  </a>
                </div>
              </div>
            </div>

            
            @endforeach
            </div>
            <div class="MS-controls">
                <button class="MS-left"><i class="fa fa-angle-left" aria-hidden="true"></i></button>
                <button class="MS-right"><i class="fa fa-angle-right" aria-hidden="true"></i></button>
             </div>
            
             @if($data['rooms']['use_view_more_button'])
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center mt-2">
        <div class="separator-container mt-0 mb-2">
            <div class="separator line-separator">✻</div>
        </div>
        <a href="{{route('rooms')}}" class="d-inline-block btn btn-simple btn-brown">
            View More
        </a>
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
@endif
      





<!-- <div class="section section-we-made-3">
    <div class="text-area py-3">
        <div class="title add-animation animation-1">
            <h2>Our Rooms</h2>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
        </div>
    </div>
    
</div> -->

<!-- special offers -->
@if($data['special_offers']['is_show'])
<div class="section section-we-made-3">
    <div class="text-area py-3">
        <div class="title add-animation animation-1">
            <h2>{{$data['special_offers']['title']}}</h2>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
        </div>
    </div>
    <div class="container">
        
        <div class="row justify-content-center">
        @foreach($data['special_offers']['show_list'] as $special_offer)
            @if(count($data['special_offers']['show_list'])==1)
            <div class="col-xs-12 col-sm-6 col-sm-offset-3 col-md-6 col-md-offset-3 col-lg-6 col-lg-offset-3">
            @elseif(count($data['special_offers']['show_list'])==2)
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
            @else
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
            @endif
                <div class="add-animation animation-1">
                    <div class="w-100 bg-img bg-img-responsive-2" style="background-image: url({{ \App\Support\Gambar::url($special_offer['image']) }});"></div>
                    <div class="mt-4 px-2 text-center">
                    <h3 class="mt-0 mb-2 text-truncate">{{$special_offer['title']}}</h3>
                    <p class="small text-brown mb-3"><i class="fa fa-bookmark"></i> {{$special_offer['sub_title']}}</p>
                    <div class="root-cut-p root-2-line-p">
                        {!!\Illuminate\Support\Str::limit($special_offer['description'], $limit = 150, $end = '...')!!}
                    </div>
                    <div class="w-100 text-center mt-3">
                        <a href="{{$special_offer['booking_link']}}" target="_blank" class="d-inline-block btn btn-black text-white">
                            Book Now
                        </a>
                        <a href="{{route('special_offer_detail',$special_offer['slug'])}}" class="d-inline-block btn p-btn btn-default">
                            Read More
                        </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        @if($data['special_offers']['use_view_more_button'])
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center mt-2">
        <div class="separator-container mt-0 mb-2">
            <div class="separator line-separator">✻</div>
        </div>
        <a href="{{route('special_offer')}}" class="d-inline-block btn btn-simple btn-brown">
            View More
        </a>
        </div>
        @endif
    </div>
    </div>
</div>
@endif

<!-- news & events -->
@if($data['news_and_events']['is_show'])
<div class="section section-we-made-3">
    <div class="text-area py-3">
        <div class="title add-animation animation-1">
            <h2>{{$data['news_and_events']['title']}}</h2>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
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
                    <div class="w-100 bg-img bg-img-responsive" style="background-image: url({{ \App\Support\Gambar::url($data_news_and_event['image']) }});"></div>
                    <div class="mt-4 px-2 text-center root-cut-p root-2-line-p">
                        <h3 class="mt-0 mb-2 text-truncate">{{$data_news_and_event['title']}}</h3>
                        {!!\Illuminate\Support\Str::limit($data_news_and_event['description'], $limit = 150, $end = '...')!!}
                        <div class="w-100 mt-3">
                            <a href="{{route('news_and_event_detail',$data_news_and_event['slug'])}}" class="btn btn-default">
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        @if($data['news_and_events']['use_view_more_button'])
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center mt-2">
        <div class="separator-container mt-0 mb-2">
            <div class="separator line-separator">✻</div>
        </div>
        <a href="{{route('news_and_event')}}" class="d-inline-block btn btn-simple btn-brown">
            View More
        </a>
        </div>
        @endif
    </div>
    </div>
</div>
@endif

<!-- nearby -->
@if($data['nearby']['is_show'])
<div class="section section-we-made-3">
    <div class="text-area py-3">
        <div class="title add-animation animation-1">
            <h2>{{$data['nearby']['title']}}</h2>
            <div class="separator-container">
                <div class="separator line-separator">✻</div>
            </div>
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
                    <div class="w-100 bg-img bg-img-responsive" style="background-image: url({{ \App\Support\Gambar::url($data_nearby['image']) }});"></div>
                    <div class="mt-4 px-2">
                    <h3 class="mt-0 mb-2 text-truncate">{{$data_nearby['title']}}</h3>
                    <div class="w-100 py-2">
                        <div class="row mb-1">
                        <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-map-marker text-brown ml-2"></i>
                        </div>
                        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            <p class="small text-truncate">{{$data_nearby['address']}}</p>
                        </div>
                        </div>
                        <div class="row mb-1">
                        <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-compass text-brown ml-2"></i>
                        </div>
                        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            <p class="small text-truncate">{{$data_nearby['distance']}} from property</p>
                        </div>
                        </div>
                        <div class="row">
                        <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <i class="fa fa-link text-brown ml-2"></i>
                        </div>
                        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                            @if(preg_match('/^(http|https)/' , $data_nearby['website_url']))
                                <a href="{{$data_nearby['website_url']}}" style="padding:0;" target="_blank"><p class="small text-brown text-truncate">Website</p></a>
                            @else
                                <a href="{{'http://'.$data_nearby['website_url']}}" style="padding:0;" target="_blank"><p class="small text-brown text-truncate">Website</p></a>
                            @endif
                        </div>
                        </div>
                    </div>
                    <div class="w-100 text-center">
                        <a href="{{$data_nearby['gmaps_url']}}" class="d-inline-block btn btn-black text-white">
                            Get Direction
                        </a>
                        <a href="{{route('nearby_detail',$data_nearby['slug'])}}" class="d-inline-block btn p-btn btn-default">
                            Read More
                        </a>
                    </div>
                    </div>
                </div>
            </div>
        @endforeach
        @if($data['nearby']['use_view_more_button'])
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center mt-2">
        <div class="separator-container mt-0 mb-2">
            <div class="separator line-separator">✻</div>
        </div>
        <a href="{{route('nearby')}}" class="d-inline-block btn btn-simple btn-brown">
            View More
        </a>
        </div>
        @endif
    </div>
    </div>
</div>
@endif

<!-- map location -->
<div class="section section-contact-3">
    <div class="contact-container">
        <div class="address-container add-animation-stopped animation-1 hidden-xs">
            <div class="address">
                <h4>Where to meet ?</h4>
                <p class="text-gray">
                    {{$base['company']['address']}}
                </p>
                <h4>Phone</h4>
                <p class="text-gray">{{$base['company']['phone']}}</p>
                <h4>By the old way</h4>
                <a href="mailto:{{$base['company']['email']}}">
                    <p class="text-gray">{{$base['company']['email']}}</p>
                </a>
            </div>
        </div>
        
        <div class="map">
            <div id="contactUsMap" class="big-map">
                <iframe class="w-100" src="{{ ($base['company']['location_embed_map'] ?? '') ?: (($base['general_setting']['google_maps_url'] ?? '') ?: ((!empty($base['company']['latitude']) && !empty($base['company']['longitude'])) ? 'https://maps.google.com/maps?q='.$base['company']['latitude'].','.$base['company']['longitude'].'&z=15&output=embed' : '')) }}" height="570" frameborder="0" style="border:0" allowfullscreen></iframe>
                <!--<iframe class="w-100" src="{{$base['company']['email']}}" height="570" frameborder="0" style="border:0" allowfullscreen></iframe>-->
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

  <script>
  $('#basicSlider').multislider({
        continuous: true,
        duration: 2000
      });
      $('#mixedSlider').multislider({
        duration: 750,
        interval: 3000
      });
</script>

@stop