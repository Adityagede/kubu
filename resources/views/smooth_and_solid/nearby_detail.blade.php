@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])
@section('custom_css')
@include(config('guestpro.theme').'._partials.css_async', ['href' => \App\Support\Aset::url('assets/disc/Lightpick-master/css/lightpick.css')])
<style>
  .lightpick-container > .lightpick-inner > .months > .month > .title{
    margin-bottom:0px !important;
  }
  .form-group input{
    border: none !important;
    border-bottom: 1px solid #bfb8b8 !important;
    border-radius: 1px ;
  }
</style>
@stop
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="section section-header">
  @include(config('guestpro.theme').'._partials.foto', ['src' => $data['image'], 'alt' => $data['title'] ?? '', 'kelas' => 'w-100 top-section', 'gaya' => 'height: 450px !important;', 'prioritas' => true])
</div>

<!-- nearby info -->
<div class="section section-we-do-1 pb-0">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <h3 class="mb-3 mt-0" role="heading" aria-level="2">{{$data['title']}}</h3>
        <div class="row mb-3 border-bottom-2">
          <div class="col-xs-12 col-sm-8 col-md-8 col-lg-8">
            <div class="row mb-1">
              <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                <i class="fa fa-map-marker text-brown ml-2"></i>
              </div>
              <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                <p class="small">{{$data['address']}}</p>
              </div>
            </div>
            <div class="row mb-1">
              <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                <i class="fa fa-compass text-brown ml-2"></i>
              </div>
              <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
                <p class="small">{{$data['distance']}} from property</p>
              </div>
            </div>
            <div class="row">
              <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                <i class="fa fa-link text-brown ml-2"></i>
              </div>
              <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11 text-left">
              @if(preg_match('/^(http|https)/' , $data['website_url']))
                <a href="{{$data['website_url']}}" target="_blank"><p class="small">{{$data['website_url']}}</p></a>
              @else
                <a href="{{'http://'.$data['website_url']}}" target="_blank"><p class="small">{{'http://'.$data['website_url']}}</p></a>
              @endif
              </div>
            </div>
          </div>
          <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 text-right">
            <a href="{{$data['gmaps_url']}}" class="btn btn-black text-white mb-2 mt-4" style="padding: 16px 25px !important;">
                Get Direction
            </a>
          </div>
        </div>
        <div class="w-100 mb-3">
          <img alt="{{ strip_tags(($data['title'] ?? '') ?: (($data['name'] ?? '') ?: (($data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::webp($data['image'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($data['image']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" class="img-responsive w-100">
        </div>
        <div class="root-full-p pt-4 mb-4">
          <p>{!!$data['description']!!}</p>
        </div>
      </div>

      <div class="col-lg-4 news_and_events-float" style="margin: auto;display: block;">
        <div class="row section-contact-2 mb-5 mt-3">
          <div class="title mb-4">
            <h4 class="mt-0" role="heading" aria-level="2">Check Availabilty</h4>
          </div>
          <div class="col-md-12 mb-1 ">
            <div class="form-group">
              <label for="checkin_input">Check in :</label>
              <input class="sdb_arrival-input form-control" id="checkin_input" type="text" placeholder="Add dates">
            </div>
          </div>
          <div class="col-md-12 mb-1">
            <div class="form-group">
              <label for="checkout_input">Check out :</label>
              <input class="sdb_departure-input form-control" id="checkout_input" type="text" placeholder="Add dates">
            </div>
          </div>
          <div class="col-md-12 mb-1">
            <div class="form-group">
              <label for="promo_input">Promo Code :</label>
              <input class="sdb_promocode-input form-control" id="promo_input" type="text" ontype="up_gp_bkforms('sdb')">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <div>
                  <button onclick="goto_be()" class="sdb_button_handle btn-black btn-contact w-100" type="button" style="border: none;">Book Now <i class="fa fa-calendar"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip', ['kalender' => true])
@stop
