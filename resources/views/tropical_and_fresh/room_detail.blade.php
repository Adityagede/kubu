@extends(config('guestpro.theme').'._layout.base',[
    'base' => $base,
    'page_data' => $data
    ])
@section('custom_css')
  <link rel="stylesheet" href="{{ asset('assets/disc/Lightpick-master/css/lightpick.css?v=0.0.9') }}">
@stop
@section('content')
<h1 class="seo-h1" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">{{ strip_tags(($data['title'] ?? '') ?: ($data['name'] ?? ($base['company']['name'] ?? ''))) }}</h1>
<!-- top section -->
<div class="w-100 d-block bg-img" style="background-image:url({{ \App\Support\Gambar::url($data['image'][0]['image_url']) }});height:450px;"></div>

<!-- room info -->
<div class="w-100 section-py">
  <div class="container">
    <div class="row">
      <div class="col-12 col-sm-12 col-md-8 col-lg-7 col-xl-7 root-full-p">
        <h3 class="title">{{$data['name']}}</h3>
        <div class="title-rooms row pt-3 pb-3 border-bottom-3 border-top-3 color-room text-left-mobile">
            <div class="col-lg-4 h5-room">
                <h5>Max Adult :</h5>
                <p><i class="fa fa-user mr-1">
                </i>{{$data['max_adults']}} Adults</p>
            </div> 
            <div class="col-lg-4 h5-room">
                <h5>Max Child :</h5>
                <p><i class="fa fa-user mr-1">
                </i>{{$data['max_children']}} Childs</p>
            </div> 
            <div class="col-lg-4 h5-room">
                <h5>Min Stay :</h5>
                <p><i class="fa fa-calendar mr-1">
                </i>{{$data['min_stay']}} Day</p>
            </div> 
        </div>
        <!-- slider -->
        <div id="myCarousel" class="carousel slide" data-ride="carousel">
          <div class="carousel-inner">
            @foreach($data['image'] as $index => $gallery)
                <div class="carousel-item {{$index==0?'active':''}}" data-slide-number="0">
                    <img class="d-block w-100" src="{{ \App\Support\Gambar::url($gallery['image_url']) }}" alt="slide {{$index}}">
                </div>
            @endforeach
          </div>
          <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
          </a>
        </div>
        <!-- slider indicator -->
        <div class="w-100 d-table pt-3 pb-2 bg-light mb-3">
          <div class="container">
            <div class="row no-gutters justify-content-center">
                @foreach($data['image'] as $index => $mini_image)
                    <div class="col-3 col-sm-3 col-md-2 col-lg-2 col-xl-2 mb-2">
                        <a id="carousel-selector-{{$index}}" style="cursor:pointer;">
                            <div class="bg-img mx-1 slider-img-indicator" style="background-image: url({{ \App\Support\Gambar::url($mini_image['image_url']) }});"></div>
                        </a>
                    </div>
                @endForeach
            </div>
          </div>
        </div>
        <p>{!!$data['description']!!}</p>
        <div class="w-100 my-2">
          <h5 class="title mb-2">Facilities :</h5>
          <ul class="list-unstyled">
            @foreach($data['facility'] as $list_facilities)
                <li class="mb-2"><i class="material-icons g-text-primary align-middle mr-2">check</i> {{$list_facilities['facility']['name']}}</li>
            @endforeach
          </ul>
        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 offset-0 offset-sm-0 offset-md-0 offset-lg-1 offset-xl-1">
        <div class="card">
          <div class="card-body">
            <h4 class="title text-center mb-2">Check Availability</h4>
            <div class="row justify-content-center">
              <div class="col-md-12 ">
                  <div class="row">
                      <div class="col-md-12 align-self-center form-group bmd-form-group">
                          <input class="bkf_arrival-input form-control" id="checkin_input" onchange="up_gp_bkforms('bkf')" type="text" placeholder="Arrival">
                          <input class="bkf_core-arrival-input" id="bkf_core-arrival-input" type="hidden">
                      </div>
                      <div class="col-md-12 align-self-center form-group bmd-form-group">
                          <input class="bkf_departure-input form-control" id="checkout_input" onchange="up_gp_bkforms('bkf')" type="text" placeholder="Departure">
                          <input class="bkf_core-departure-input" id="bkf_core-departure-input" type="hidden">
                      </div>
                      <div class="col-md-12 align-self-center form-group bmd-form-group">
                          <input class="bkf_promocode-input form-control" id="promo_input" onchange="up_gp_bkforms('bkf')" ontype="up_gp_bkforms('bkf')" type="text" placeholder="Promo Code">
                      </div>
                      <div class="col-md-12 align-self-center">
                          <button onclick="goto_be(true)" class="bkf_button_handle btn g-btn-primary btn-block" type="button">Book Now</button>
                      </div>
                  </div>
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
<!--   Core JS Files   -->
<script src="{{ asset(config('guestpro.theme').'/js/core/jquery.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/core/popper.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/core/bootstrap-material-design.min.js') }}" type="text/javascript"></script>
<script src="{{ asset(config('guestpro.theme').'/js/plugins/moment.min.js') }}"></script>
<!--	Plugin for the Datepicker, full documentation here: https://github.com/Eonasdan/bootstrap-datetimepicker -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-datetimepicker.min.js') }}" type="text/javascript"></script>
<!--  Plugin for the Sliders, full documentation here: http://refreshless.com/nouislider/ -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/nouislider.min.js') }}" type="text/javascript"></script>
<!--	Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-tagsinput.min.js') }}"></script>
<!--	Plugin for Select, full documentation here: http://silviomoreto.github.io/bootstrap-select -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/bootstrap-selectpicker.min.js') }}" type="text/javascript"></script>
<!--	Plugin for Fileupload, full documentation here: http://www.jasny.net/bootstrap/javascript/#fileinput -->
<script src="{{ asset(config('guestpro.theme').'/js/plugins/jasny-bootstrap.min.js') }}" type="text/javascript"></script>
<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Material Kit: parallax effects, scripts for the example pages etc -->
<script src="{{ asset(config('guestpro.theme').'/js/material-kit.js?v=2.1.1') }}" type="text/javascript"></script>
<script type="text/javascript" src="{{ route('gp_be_config.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/disc/Lightpick-master/lightpick.js?v=0.0.9') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/script.min.js') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/new_be_script.js') }}"></script>
<!-- custom slider -->
<script type="text/javascript">
    $(document).ready(function () {

        $('#myCarousel').carousel({
            interval: 5000
        });

        $('#carousel-text').html($('#slide-content-0').html());

        //Handles the carousel thumbnails
        $('[id^=carousel-selector-]').click(function () {
            var id = this.id.substr(this.id.lastIndexOf("-") + 1);
            var id = parseInt(id);
            $('#myCarousel').carousel(id);
        });


        // When the carousel slides, auto update the text
        $('#myCarousel').on('slid.bs.carousel', function (e) {
            var id = $('.carousel-item.active').data('slide-number');
        });
    });

</script>
@stop
