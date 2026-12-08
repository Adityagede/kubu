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
  </style>
@stop
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="section section-header" style="z-index: 99 !important;">
    @include(config('guestpro.theme').'._partials.foto', ['src' => $data['image'][0]['image_url'], 'alt' => $data['name'], 'kelas' => 'w-100 top-section', 'gaya' => 'height: 450px !important;', 'prioritas' => true])
</div>


<!-- DETAIL ROOMS -->
<div class="container-fluid pl-6 pt-5 pb-3">
  <div class="row">
    <div class="col-lg-6 pr-5 pl-5">
        <div class="title-rooms">
            <h2 class="sub-room-1" style="font-weight: 100">{{$data['name']}}</h2>
        </div>
    </div>
  </div>
</div>


<div class="container-fluid plbr-6 pt-0">
  <div class="row">
    <div class="col-lg-6 pr-5 pl-5 margin-room-mobile">
        <div class="title-rooms row pt-3 pb-3 border-bottom-3 border-top-3 color-room text-left-mobile">
            <div class="col-lg-4 h5-room">
                <h5 role="heading" aria-level="3">Max Adult :</h5>
                <p>{{$data['max_adults']}} Adults</p>
            </div> 
            <div class="col-lg-4 h5-room">
                <h5 role="heading" aria-level="3">Max Child :</h5>
                <p>{{$data['max_children']}} Childs</p>
            </div> 
            <div class="col-lg-4 h5-room">
                <h5 role="heading" aria-level="3">Min Stay :</h5>
                <p>{{$data['min_stay']}} Day</p>
            </div> 
        </div>

        <div class="room-desc pt-4 text-left-mobile-desc">
            <p style="color: #555555">{!!$data['description']!!}</p>
        </div>
        <a href="{{config('guestpro.be_app_url').config('guestpro.be_merchant_code').'/hotel-direct-detail/room_type/room_type/'.$data['id']}}" target="_blank" class="d-inline-block btn btn-black text-white mt-4">
                      Book Now
                  </a>
    </div>


    <div class="col-lg-6">
        <div class="row mb-5">
          <div class="section section-we-are-2 py-0 mb-4">
                <div id="carousel" class="mb-3">
                <div id="section-we-are-2" class="carousel slide add-animation-stopped add-animation-stopped-1" data-interval="20000">
                    <!-- Wrapper for slides -->
                    <div class="carousel-inner pattern-image animate">
                        @foreach($data['image'] as $index => $gallery)
                            <div class="item {{$index==0?'active':''}}">
                                <img src="{{ \App\Support\Gambar::webp($gallery['image_url'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($gallery['image_url']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" alt="slide {{$index}}" class="full-image">
                            </div>
                        @endforeach
                    </div>
                    <!-- Controls -->
                    <a class="left carousel-control" href="#section-we-are-2" data-slide="prev" aria-label="Previous photo"><span class="fa fa-angle-left"></span></a>      
                    <a class="right carousel-control" href="#section-we-are-2" data-slide="next" aria-label="Next photo"><span class="fa fa-angle-right"></span></a>         
                </div>
                </div>
                <div class="d-block pr-4 scroll-slider" style="width: 639.5px !important">
                    @foreach($data['image'] as $index => $mini_image)
                        <div class="d-inline-block align-middle mr-2" style="width: 150px;">
                            @include(config('guestpro.theme').'._partials.foto', ['src' => $mini_image['image_url'], 'alt' => $data['name'].' '.($index + 1), 'kelas' => 'w-100 slider-img-indicator', 'sizes' => '150px', 'lebar' => [240, 480], 'atribut' => 'data-target="#section-we-are-2" data-slide-to="'.$index.'"'])
                        </div>
                    @endForeach
                </div>
            </div>
    </div>
  </div>
</div>
</div>


<!-- facilities -->
<div class="container-fluid plbr-6 pt-5" style="background-color: #f1f1f1;padding-top: 90px !important;padding-bottom: 90px !important;">
  <div class="row">
    <div class="col-lg-6 pl-5 pr-5">   
        <div class="row">
            <div class="col-lg-5 m-1 img-2 img-rooms-1">
               <img alt="{{ strip_tags(($data['title'] ?? '') ?: (($data['name'] ?? '') ?: (($data['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::webp($data['image'][0]['image_url'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($data['image'][0]['image_url']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" style="width:485px !important;height:350px !important;">
            </div>
        </div>
    </div>
    <div class="col-lg-6 pr-5 pl-5">
        <h5 class="title mb-2 text-left text-uppercase room" role="heading" aria-level="3">Room Facilities :</h5>
          <ul class="list-unstyled in-room">
            @foreach($data['facility'] as $list_facilities)
                <li class="mb-2"><i class="material-icons g-text-primary align-middle mr-2">check</i> {{$list_facilities['facility']['name']}}</li>
            @endforeach
          </ul>   
    </div>
  </div>
</div>

<!-- room info -->

@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip', ['kalender' => true])
@stop
