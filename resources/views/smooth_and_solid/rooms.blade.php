@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])
    @section('custom_css')

@if($base['general_setting']['use_pop_up_offers'])
  @if($base['general_setting']['pop_up_route_show'] == '*')
    @include(config('guestpro.theme').'._partials.popup',[
      'popup'=>$base['general_setting']
      ])
  @endif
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
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="section section-header">
  @include(config('guestpro.theme').'._partials.foto', ['src' => $data['image'], 'alt' => $data['title'] ?? '', 'kelas' => 'w-100 top-section', 'prioritas' => true])
</div>

<!-- check availabilty -->
<div class="section section-contact-2 check-be" id="contact" style="background-color: #fff;z-index: 9 !important">
    <div class="container check-be-container"  style="background-color: #fff">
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


<!-- All Rooms -->
<div class="section section-we-do-1">
  <div class="container">
    <div class="section container row border-bottom-2 pad-top-4">
      <div class="col-lg-6"><div class="add-animation animation-1"><h2 class="pad-top-4 pb-4">{{$data['title']}}</h2></div></div>
      <div class="col-lg-6"><div class="add-animation animation-1"><p>{!!($data['description'])!!}</p></div></div>
    </div>
    @foreach($list as $room_data)
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 pb-4 pt-4" style="border-bottom: 2px solid #eee">
      <div class="row">
        <div class="col col-lg-4 pl-0 pr-0">
          <!-- <p class="sub-room-1">Rooms</p> -->
          <h3 class="mb-0 mt-0 text-truncate sub-room-1">{{$room_data['name']}}</h3>
            <div class="col-lg-8 pb-2 pt-4 mobile">
              <img alt="{{ strip_tags(($room_data['title'] ?? '') ?: (($room_data['name'] ?? '') ?: (($room_data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100 img-responsive mobile" src="{{ \App\Support\Gambar::webp($room_data['image'][0]['image_url'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($room_data['image'][0]['image_url']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" width="750" height="499" style="object-fit: cover !important;height: 199px !important;width: 750px !important;">
            </div>
            <br>
            <div class="desc-content">
             <p>{!!\Illuminate\Support\Str::limit($room_data['description'], $limit = 70, $end = ' [...]')!!}</p>
           </div>
          <div class="w-100 text-left text-xsm-center mt-5">
            <a href="{{config('guestpro.be_app_url').config('guestpro.be_merchant_code').'/hotel-direct-detail/room_type/room_type/'.$room_data['id']}}" target="_blank" class="d-inline-block btn btn-black text-white">
                Book Now
            </a>
            <a href="{{URL::to('/room/'.$room_data['slug'])}}" class="d-inline-block btn p-btn btn-default">
                Read More<span class="sr-only"> about {{ $room_data['name'] }}</span>
            </a>
          </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-lg-8 root-cut-p root-3-line-p d-inline-block desktop">
          <img alt="{{ strip_tags(($room_data['title'] ?? '') ?: (($room_data['name'] ?? '') ?: (($room_data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="w-100 img-responsive" src="{{ \App\Support\Gambar::webp($room_data['image'][0]['image_url'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($room_data['image'][0]['image_url']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" width="750" height="499" style="object-fit: cover !important;height: 499px !important;width: 750px !important;">
        </div>
      </div>
    </div>
    @endForeach
        
  </div>
</div>
@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip', ['kalender' => true, 'slider_kamar' => true])
@stop
