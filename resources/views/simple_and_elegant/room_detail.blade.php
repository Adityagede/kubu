@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])
@section('custom_css')
  <link rel="stylesheet" href="{{ asset('assets/disc/Lightpick-master/css/lightpick.css?v=0.0.9') }}">
  <style>
    .lightpick-container > .lightpick-inner > .months > .month > .title{
        margin-bottom:0px !important;
    }
  </style>
@stop
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="section section-header">
    <div class="bg-img w-100 top-section" style="background-image: url({{ \App\Support\Gambar::url($data['image'][0]['image_url']) }});height: 450px !important;"></div>
</div>

<!-- room info -->
<div class="section section-we-do-1 pb-0">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-7 root-full-p mb-4">
            <h3 class="mb-3 mt-0 text-center">{{$data['name']}}</h3>
            <div class="separator-container">
                    <div class="separator line-separator">✻</div>
                </div>
                <div class="title-rooms mb-4 row pt-3 pb-3 border-bottom-3 border-top-3 color-room text-center text-left-mobile">
                  <div class="col-lg-4 h5-room">
                    <h5 style="font-size:1em">Max Adult :</h5>
                    <p><i class="fa fa-user mt-3"></i>{{$data['max_adults']}} Adults</p>
                  </div> 
                  <div class="col-lg-4 h5-room">
                    <h5 style="font-size:1em">Max Child :</h5>
                    <p><i class="fa fa-user mt-3"></i>{{$data['max_children']}} Childs</p>
                  </div> 
                  <div class="col-lg-4 h5-room">
                    <h5 style="font-size:1em">Min Stay :</h5>
                    <p><i class="fa fa-user mt-3"></i>{{$data['min_stay']}} Day</p>
                  </div> 
                </div>
            <div class="section section-we-are-2 py-0 mb-4">
                <div id="carousel" class="mb-3">
                <div id="section-we-are-2" class="carousel slide add-animation-stopped add-animation-stopped-1" data-interval="20000">
                    <!-- Wrapper for slides -->
                    <div class="carousel-inner pattern-image animate">
                       @foreach($data['image'] as $index => $gallery)
                            <div class="item {{$index==0?'active':''}}">
                                <img src="{{ \App\Support\Gambar::url($gallery['image_url']) }}" alt="slide {{$index}}" class="full-image">
                            </div>
                        @endforeach
                    </div>
                    <!-- Controls -->
                    <a class="left carousel-control" href="#section-we-are-2" data-slide="prev"><span class="fa fa-angle-left"></span></a>      
                    <a class="right carousel-control" href="#section-we-are-2" data-slide="next"><span class="fa fa-angle-right"></span></a>         
                </div>
                </div>
                <div class="d-block mr-0 scroll-slider">
                    @foreach($data['image'] as $index => $mini_image)
                        <div class="d-inline-block align-middle mr-2" style="width: 170px;">
                            <div class="w-100 bg-img slider-img-indicator" data-target="#section-we-are-2" data-slide-to="{{$index}}" style="background-image: url({{ \App\Support\Gambar::url($mini_image['image_url']) }});">
                            </div>
                        </div>
                    @endForeach
                </div>
            </div>
            <p>{!!$data['description']!!}</p>
            <h4 class="text-left">Facilities</h4>
            <ul class="text-left">
               @foreach($data['facility'] as $list_facilities)
                    <li class="list-unstyle mb-1"><i class="fa fa-check-square-o text-brown"></i> {{$list_facilities['facility']['name']}}</li>
                @endforeach
            </ul>
            </div>
            <div class="col-md-3 col-md-offset-2">
              <div class="row section-contact-2">
                <div class="title mb-4">
                  <h4 class="mt-0">Check Availabilty</h4>
                <div class="separator-container">
                    <div class="separator line-separator">✻</div>
                </div>
                </div>
                <div class="col-md-12 mb-1">
                  <div class="form-group">
                    <label>Arrival Date</label>
                    <input class="bkf_arrival-input form-control be-border" id="checkin_input" type="text" placeholder="Arrival">
                  </div>
                </div>
                <div class="col-md-12 mb-1">
                  <div class="form-group">
                    <label>Departure Date</label>
                    <input class="bkf_departure-input form-control be-border" id="checkout_input" type="text" placeholder="Departure">
                  </div>
                </div>
                <div class="col-md-12 mb-1">
                  <div class="form-group">
                    <label>Promo Code</label>
                    <input class="bkf_promocode-input form-control be-border" id="promo_input" type="text" placeholder="Promo Code">
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group">
                    <div id="sdb_button_handle">
                      <button class="bkf_button_handle btn btn-lg btn-black btn-contact w-100" onclick="goto_be()" type="button">Book Now <i class="fa fa-calendar"></i></button>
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
@stop
