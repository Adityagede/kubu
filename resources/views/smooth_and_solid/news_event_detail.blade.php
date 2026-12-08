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
      border:none !important;
      border-bottom: 1px solid #bfb8b8 !important;
      border-radius: 1px !important;
    }
  </style>
@stop
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="section section-header">
  @include(config('guestpro.theme').'._partials.foto', ['src' => $data['image'], 'alt' => $data['title'] ?? '', 'kelas' => 'w-100 top-section', 'gaya' => 'height: 450px !important;', 'prioritas' => true])
</div>

<!-- room info -->
<div class="section section-we-do-1 pb-0">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7 root-full-p">
        <h3 class="mb-2 mt-3" role="heading" aria-level="2">{{$data['title']}}</h3>
        <span class="mb-4 small" style="display: block;"><i class="fa fa-calendar text-brown mr-2"></i> {{date_format(date_create($data['created_at']),'d F Y')}} <i class="fa fa-bookmark text-brown"></i>{{$data['page_type']}}</span>
        <div class="w-100 mb-3">
          <img alt="{{ strip_tags(($data['title'] ?? '') ?: (($data['name'] ?? '') ?: (($data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::webp($data['image'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($data['image']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" class="img-responsive w-100">
        </div>
        <p>{!!$data['description']!!}</p>
        <h4 role="heading" aria-level="3" class="mb-2">Share this :</h4>
        <div class="w-100">
          <a href="http://www.facebook.com/sharer/sharer.php?u={{route('news_and_event_detail',$data['slug'])}}" class="btn btn-lg text-brown d-inline-block mr-3 p-1 border-0">
            <i class="fa fa-facebook-square fa-2x" aria-hidden="true"></i><span class="sr-only">Share on Facebook</span>
          </a>
          <a href="http://twitter.com/share?url={{route('news_and_event_detail',$data['slug'])}}&text={{$data['title']}}" class="btn btn-lg text-brown d-inline-block p-1 border-0">
            <i class="fa fa-twitter-square fa-2x" aria-hidden="true"></i><span class="sr-only">Share on Twitter</span>
          </a>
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
              <label for="promo_input">Promo code :</label>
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
