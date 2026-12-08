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
        height: 48px;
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
<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
    @foreach($data['image_list'] as $slider)
        <div class="carousel-item {{$loop->index==0?'active':''}}">
            <img alt="{{ strip_tags(($slider['title'] ?? '') ?: (($slider['name'] ?? '') ?: (($slider['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="d-block w-100" src="{{ \App\Support\Gambar::url($slider['image_url']) }}" alt="Slide {{$loop->index}}">
        </div>
    @endforeach
    </div>
    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
    </a>
</div>

<!-- Check Availability -->
<div class="container-fluid bg-light">
    <div class="row justify-content-center">
    <div class="col-md-11 ">
        <div class="container-fluid py-4 mb-2">
            <div class="row">
            <div class="col-md-3 align-self-center py-3">
                <input class="bkf_arrival-input form-control" id="checkin_input" onchange="up_gp_bkforms('bkf')" type="text" placeholder="Arrival">
                <input class="bkf_core-arrival-input" id="bkf_core-arrival-input" type="hidden">
            </div>
            <div class="col-md-3 align-self-center py-3">
                <input class="bkf_departure-input form-control" id="checkout_input" onchange="up_gp_bkforms('bkf')" type="text" placeholder="Departure">
                <input class="bkf_core-departure-input" id="bkf_core-departure-input" type="hidden">
            </div>
            <div class="col-md-3 align-self-center py-3">
                <input class="bkf_promocode-input form-control" id="promo_input" onchange="up_gp_bkforms('bkf')" ontype="up_gp_bkforms('bkf')" type="text" placeholder="Promo Code">
            </div>
            <div class="col-md-3 align-self-center">
                <button onclick="goto_be(true)" class="bkf_button_handle btn g-btn-primary btn-block" type="button">Book Now</button>
            </div>
            </div>
        </div>
    </div>
    </div>
</div>

<!-- description -->
<div class="w-100 section-py">
    <div class="container-fluid">
    <div class="row">
        <div class="col-md-8 ml-auto mr-auto text-center home-desc">
        <h3 class="title">{{$data['title']}}</h3>
        <p>{!!$data['description']!!}</p>
        </div>
    </div>
    </div>
</div>

<!-- facilities -->
@if($data['facility']['is_show'])
<div class="bg-light w-100 section-py">
    <div class="container">
        <div class="row">
            <div class="col-md-8 ml-auto mr-auto text-center">
            <h3 class="title mb-2">Facilities</h3>
            @if($data['facility']['use_view_more_button'])
            <a href="{{route('facilities')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
            @endif
            </div>
        </div>
        <div class="row justify-content-center mt-4">
            @foreach($data['facility']['show_list'] as $facility)
                <div class="col-6 col-sm-6 col-md-3 col-lg-2 col-xl-2 text-center">
                    <div class="pt-3">
                        <div class="icon g-text-primary">
                            <img alt="{{ strip_tags(($facility['title'] ?? '') ?: (($facility['name'] ?? '') ?: (($facility['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" width="30" src="{{$facility['icon']}}" >
                        </div>
                        <h5 class="info-title mt-2">{{$facility['name']}}</h5>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Rooms -->
@if($data['rooms']['is_show'])
<div class="w-100 section-py">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 ml-auto mr-auto text-center">
                <h3 class="title mb-2">{{$data['rooms']['title']}}</h3>
                @if($data['rooms']['use_view_more_button'])
                <a href="{{route('rooms')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
                @endif
                <div class="row justify-content-center pb-3">
                    @foreach($data['rooms']['show_list'] as $room)
                    @if(count($data['rooms']['show_list'])==1)
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    @elseif(count($data['rooms']['show_list'])==2)
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-4">
                    @else
                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                    @endif
                        <div class="card card-plain text-center">
                            <div class="card-header card-header-image">
                            <a href="{{route('room_detail',$room['slug'])}}">
                                <img alt="{{ strip_tags(($room['title'] ?? '') ?: (($room['name'] ?? '') ?: (($room['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" class="bg-img bg-img-responsive w-100" src="{{ \App\Support\Gambar::url($room['image'][0]['image_url']) }}" style="border-radius:0px!important;object-fit:cover;">
                            </a>
                            <div class="colored-shadow" style="background-image: url('({{$room['image'][0]['image_url']}}');opacity:1;"></div>
                            </div>
                            <div class="card-body">
                            <h4 class="title mt-3 mb-2">{{$room['name']}}</h4>
                            <a href="{{route('room_detail',$room['slug'])}}" class="btn g-btn-primary">read more</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- pemisah -->
<div class="container-fluid">
    <div class="row">
    <div class="col-12">
        <div class="d-block w-100" style="background-color: #f2f2f2; padding: 3px 0px;"></div>
    </div>
    </div>
</div>

<!-- Special Offers -->
@if($data['special_offers']['is_show'])
<div class="w-100 section-py">
    <div class="container-fluid">
    <div class="row">
        <div class="col-md-12 ml-auto mr-auto">
        <h3 class="title w-100 text-center mb-2">{{$data['special_offers']['title']}}</h3>
        <div class="w-100 text-center">
        @if($data['special_offers']['use_view_more_button'])
            <a href="{{route('special_offer')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
        @endif
        </div>
        <div class="row justify-content-center">
            @foreach($data['special_offers']['show_list'] as $special_offer)
            <div class="col-md-4">
            <div class="card card-blog">
                <div class="card-header card-header-image">
                <a href="{{route('special_offer_detail',$special_offer['slug'])}}">
                    <div class="w-100 bg-img bg-img-responsive-2 rounded" style="background-image: url('{{ \App\Support\Gambar::url($special_offer['image']) }}');"></div>
                </a>
                <div class="colored-shadow" style="background-image: url('{{ \App\Support\Gambar::url($special_offer['image']) }}');opacity:1;"></div>
                </div>
                <div class="card-body root-cut-p root-2-line-p">
                    <h6 class="card-category g-text-tertiary"><i class="material-icons" style="margin-left: -4px !important;">turned_in</i> {{$special_offer['sub_title']}}</h6>
                    <h4 class="card-title text-truncate">{{$special_offer['title']}}</h4>
                    <div class="card-description text-ellipse txt-e-2" style="height: 47px;">
                            {!!\Illuminate\Support\Str::limit($special_offer['description'], $limit = 150, $end = '...')!!}
                    </div>
                </div>
                <div class="card-footer">
                <p class="w-100 text-center d-inline-box align-middle">
                    <a href="#" onclick="goto_be_quick()" role="button" class="btn g-btn-secondary mx-1">
                    <i class="material-icons mr-1">calendar_today</i> Book Now
                    </a>
                    <a href="{{route('special_offer_detail',$special_offer['slug'])}}" role="button" class="btn g-btn-primary mx-1">
                    Read More <i class="material-icons ml-1">arrow_right_alt</i>
                    </a>
                </p>
                </div>
            </div>
            </div>
            @endForeach
        </div>
        </div>
    </div>
    </div>
</div>

<!-- pemisah -->
<div class="container-fluid">
    <div class="row">
    <div class="col-12">
        <div class="d-block w-100" style="background-color: #f2f2f2; padding: 3px 0px;"></div>
    </div>
    </div>
</div>
@endif

<!-- News & Event -->
@if($data['news_and_events']['is_show'])
<div class="w-100 section-py">
    <div class="container-fluid">
    <div class="row">
        <div class="col-md-12 ml-auto mr-auto">
        <h3 class="title w-100 text-center mb-2">{{$data['news_and_events']['title']}}</h3>
        <div class="w-100 text-center">
        @if($data['news_and_events']['use_view_more_button'])
            <a href="{{route('news_and_event')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
        @endif
        </div>
        <div class="row justify-content-center">
            @foreach($data['news_and_events']['show_list'] as $list_news_and_event)
                @if(count($data['news_and_events']['show_list'])==1)
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                @elseif(count($data['news_and_events']['show_list'])==2)
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-4">
                @else
                <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                @endif
                    <div class="card card-blog">
                        <div class="card-header card-header-image">
                        <a href="{{route('news_and_event_detail',$list_news_and_event['slug'])}}">
                            <div class="w-100 bg-img bg-img-responsive rounded" style="background-image: url('{{ \App\Support\Gambar::url($list_news_and_event['image']) }}') !important;"></div>
                        </a>
                        <div class="colored-shadow" style="background-image: url('{{ \App\Support\Gambar::url($list_news_and_event['image']) }}');opacity:1;"></div>
                        </div>
                        <div class="card-body root-2-line-p root-cut-p">
                            @if($list_news_and_event['page_type']=='NEWS')
                                <h6 class="card-category text-info">News</h6>
                            @else
                                <h6 class="card-category text-danger">Event</h6>
                            @endIf
                            <h4 class="card-title text-truncate">{{$list_news_and_event['title']}}</h4>
                            {!!\Illuminate\Support\Str::limit($list_news_and_event['description'], $limit = 150, $end = '...')!!}
                        </div>
                        <div class="card-footer">
                        <div class="w-100 text-center">
                            <a href="{{route('news_and_event_detail',$list_news_and_event['slug'])}}" role="button" class="btn g-btn-primary">
                            Read More <i class="material-icons">arrow_right_alt</i>
                            </a>
                        </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        </div>
    </div>
    </div>
</div>

<!-- pemisah -->
<div class="container-fluid">
    <div class="row">
    <div class="col-12">
        <div class="d-block w-100" style="background-color: #f2f2f2; padding: 3px 0px;"></div>
    </div>
    </div>
</div>
@endif

<!-- Nearby -->
@if($data['nearby']['is_show'])
<div class="w-100 section-py">
    <div class="container-fluid">
    <div class="row">
        <div class="col-md-12 ml-auto mr-auto">
        <h3 class="title w-100 text-center mb-2">{{$data['nearby']['title']}}</h3>
        <div class="w-100 text-center">
        @if($data['nearby']['use_view_more_button'])
            <a href="{{route('nearby')}}" role="button" class="btn btn-sm g-btn-primary">View More</a>
        @endif
        </div>
        <div class="row justify-content-center">
        @foreach($data['nearby']['show_list'] as $nearby)
            @if(count($data['nearby']['show_list'])==1)
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
            @elseif(count($data['nearby']['show_list'])==2)
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-4">
            @else
            <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
            @endif
            <div class="card card-blog">
                <div class="card-header card-header-image">
                    <a href="{{route('nearby_detail',$nearby['slug'])}}">
                        <div class="w-100 bg-img bg-img-responsive rounded" style="background-image: url('{{ \App\Support\Gambar::url($nearby['image']) }}');"></div>
                    </a>
                    <div class="colored-shadow" style="background-image: url('{{ \App\Support\Gambar::url($nearby['image']) }}');opacity:1;"></div>
                </div>
                <div class="card-body">
                <h4 class="card-title text-truncate">{{$nearby['title']}}</h4>
                <div class="row no-gutters">
                    <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">
                    <i class="material-icons text-success">
                        place
                    </i>
                    </div>
                    <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">
                    <p class="text-dark ml-1">{{$nearby['address']}}</p>
                    </div>
                </div>
                <div class="row no-gutters">
                    <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">
                    <i class="material-icons text-success">
                        explore
                    </i>
                    </div>
                    <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">
                    <p class="text-dark ml-1">{{$nearby['distance']}} from property</p>
                    </div>
                </div>
                <!--<div class="row no-gutters">-->
                <!--    <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1">-->
                <!--    <i class="material-icons text-success">-->
                <!--        link-->
                <!--    </i>-->
                <!--    </div>-->
                <!--    <div class="col-11 col-sm-11 sol-md-11 col-lg-11 col-xl-11">-->
                <!--    @if(preg_match('/^(http|https)/' , $nearby['website_url']))-->
                <!--        <a href="{{$nearby['website_url']}}" target="_blank"><p class="text-success ml-1">Website</p></a>-->
                <!--    @else-->
                <!--        <a href="{{'http://'.$nearby['website_url']}}" target="_blank"><p class="text-success ml-1">Website</p></a>-->
                <!--    @endif-->
                <!--    </div>-->
                <!--</div>-->
                </div>
                <div class="card-footer">
                <div class="w-100 text-center d-inline-box align-middle">
                    <a href="{{$nearby['gmaps_url']}}" role="button" class="btn g-btn-secondary mx-1">
                    <i class="material-icons mr-1">near_me</i> Get Direction
                    </a>
                    <a href="{{route('nearby_detail',$nearby['slug'])}}" role="button" class="btn g-btn-primary mx-1">
                    Read More <i class="material-icons ml-1">arrow_right_alt</i>
                    </a>
                </div>
                </div>
            </div>
            </div>
            @endforeach
        </div>
        </div>
    </div>
    </div>
</div>
@endif

<!-- google maps -->
<div class="w-100">
    <iframe class="w-100" src="{{ ($base['company']['location_embed_map'] ?? '') ?: (($base['general_setting']['google_maps_url'] ?? '') ?: ((!empty($base['company']['latitude']) && !empty($base['company']['longitude'])) ? 'https://maps.google.com/maps?q='.$base['company']['latitude'].','.$base['company']['longitude'].'&z=15&output=embed' : '')) }}" height="500" frameborder="0" style="border:0" allowfullscreen></iframe>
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
<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Material Kit: parallax effects, scripts for the example pages etc -->
<script src="{{ asset(config('guestpro.theme').'/js/material-kit.js?v=2.1.1') }}" type="text/javascript"></script>
<script type="text/javascript" src="{{ route('gp_be_config.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/disc/Lightpick-master/lightpick.js?v=0.0.9') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/script.min.js') }}"></script>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/new_be_script.js') }}"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(document).ready(function() {
        //init DateTimePickers
        materialKit.initFormExtendedDatetimepickers();
        $('.datepicker').datetimepicker({
            icons: {
                time: "fa fa-clock-o",
                date: "fa fa-calendar",
                up: "fa fa-chevron-up",
                down: "fa fa-chevron-down",
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-screenshot',
                clear: 'fa fa-trash',
                close: 'fa fa-remove'
            },
            format: 'LT'
        });
    });
</script>
@stop