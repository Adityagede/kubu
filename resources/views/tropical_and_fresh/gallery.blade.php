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
@php $i=1; $a=1; @endphp
<!-- top section -->
<div class="w-100 d-block bg-img" style="background-image:url('{{ \App\Support\Gambar::url($data['image']) }}');height:300px;"></div>

<!-- gallery -->
<div class="w-100 section-py">
  <div class="container accordion" id="accordionExample">
    <div class="row no-gutters">
      <div class="col-12 mb-3 text-center">
        <h2 class="title">{{$data['title']}}</h2>
        <p>{!!$data['description']!!}</p>
      </div>
      @foreach($list as $index => $list_gallery)
        @if(count($list) !== 0)
          <div class="col-12">
            <div class="w-100 d-table mb-2 pb-2 px-1">
              <div class="w-100 d-table" data-toggle="collapse" data-target="#{{$list_gallery['id']}}" aria-expanded="true" aria-controls="collapseOne" style="cursor: pointer;">
                <h3 class="d-inline-block align-middle float-left my-0">{{$list_gallery['title']}}</h3>
                <div class="d-inline-block align-middle float-right mt-1 g-text-primary">
                  <i class="material-icons">expand_more</i>
                </div>
              </div>
              <span class="w-100 d-block mt-2" style="height: 2px; background-color: var(--primary-color) !important;"></span>
            </div>
            <div class="collapse show mb-3" id="{{$list_gallery['id']}}" aria-labelledby="headingOne" data-parent="#accordionExample">
              <div class="row no-gutters">
                @foreach($list_gallery['image_list'] as $image_gallery)
                  <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 p-1">
                    <div class="w-100 bg-img d-block gallery-item position-relative" style="height: 300px; background-image:url('{{ \App\Support\Gambar::url($image_gallery['image_url']) }}')">
                      <a class="overlay" data-toggle="modal" data-target="#{{$image_gallery['id']}}" style="cursor:pointer;">
                        <div class="icon g-text-primary position-absolute">
                          <i class="material-icons" style="font-size:48px !important;">add</i>
                        </div>
                      </a>
                      <div class="modal fade" id="{{$image_gallery['id']}}" role="dialog" aria-labelledby="galleryImage" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <img alt="{{ strip_tags(($image_gallery['title'] ?? '') ?: (($image_gallery['name'] ?? '') ?: (($image_gallery['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::url($image_gallery['image_url']) }}" class="img-fluid">
                            </div>
                          </div>
                        </div>
                      </div>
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
<script>
  /**
  https://stackoverflow.com/a/27896910
   */
  // $('#tabAll').on('click',function(){
  //   $('#tabAll').parent().addClass('active');  
  //   $('.tab-pane').addClass('active in');  
  //   $('[data-toggle="tab"]').parent().removeClass('active');
  // });
  // $( document ).ready(function() {
  //   $('#tabAll').parent().addClass('active');  
  //   $('.tab-pane').addClass('active in');  
  //   $('[data-toggle="tab"]').parent().removeClass('active');
  // });
</script>
@stop