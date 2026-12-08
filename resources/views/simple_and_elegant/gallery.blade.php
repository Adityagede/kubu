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
  <div class="bg-img w-100 top-section" style="background-image: url('{{ \App\Support\Gambar::url($data['image']) }}')"></div>
</div>

<div class="section section-we-made-3 section-with-hover">
    <div class="title add-animation-stopped mb-3">
        <h2>{{$data['title']}}</h2>
        <p>{!!($data['description'])!!}</p>
        <div class="separator-container">
            <div class="separator line-separator">✻</div>
        </div>
    </div>
    <div class="container" id="accordion" role="tablist" aria-multiselectable="true">
    <!-- category -->
    @foreach($list as $index => $list_gallery)
        @if(count($list) !== 0)
            <div class="w-100">
                <!-- caption -->
                <div class="w-100 d-table mb-2 pb-2">
                <div class="w-100 d-table" data-toggle="collapse" data-parent="#accordion" href="#{{$list_gallery['id']}}" aria-expanded="true" aria-controls="collapseOne" style="cursor: pointer;">
                    <h3 class="d-inline-block align-middle float-left my-0">{{$list_gallery['title']}}</h3>
                    <div class="d-inline-block align-middle float-right mt-1 text-brown">
                    <i class="material-icons">expand_more</i>
                    </div>
                </div>
                <span class="w-100 d-block mt-2" style="height: 2px; background-color: var(--primary-color) !important;"></span>
                </div>
                <div class="container-fluid collapse in mb-3" id="{{$list_gallery['id']}}" role="tabpanel" aria-labelledby="headingOne">
                <!-- image -->
                    <div class="row">
                    @foreach($list_gallery['image_list'] as $image_gallery)
                            <div class="col-xs-12 col-sm-16 col-md-4 col-lg-4">
                                <div class="project add-animation-stopped animation-1">
                                    <div class="bg-img gallery-img" style="background-image: url('{{ \App\Support\Gambar::url($image_gallery['image_url']) }}');"></div>
                                    <a class="over-area color-2" href="javascript:void(0)" onClick="rubik.showModal(this)" data-target="project_{{$image_gallery['id']}}">
                                        <div class="content">
                                            <h4>{{$image_gallery['title']}}</h4>
                                            <p>Click to open Image modal.</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    @endforeach
    </div>
</div>

<!-- gallery popup -->
  <!-- image 1 -->
  @foreach($list as $list_gallery)
    @foreach($list_gallery['image_list'] as $index => $image_gallery)
        <div class="project-content" id="project_{{$image_gallery['id']}}">
            <div class="project-details">
            <span class="icon-close"><i class="pe-7s-close-circle"></i></span>
            <div class="container">
                <div class="project-title mt-3">
                    <h2 class="text-center">{{$image_gallery['title']}}</h2>
                    <div class="separator-container">
                    <div class="separator line-separator">✻</div>
                    </div>
                </div>
                <div class="row">
                <div class="col-md-12">
                    <img alt="{{ strip_tags(($image_gallery['title'] ?? '') ?: (($image_gallery['name'] ?? '') ?: (($image_gallery['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::url($image_gallery['image_url']) }}" class="w-100">
                </div>
                </div>
            </div>
            </div>
        </div>
        @endforeach
    @endforeach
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

@stop