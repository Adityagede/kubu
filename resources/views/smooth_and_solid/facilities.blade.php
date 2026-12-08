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
  @include(config('guestpro.theme').'._partials.foto', ['src' => $data['image'], 'alt' => $data['title'] ?? '', 'kelas' => 'w-100 top-section', 'prioritas' => true])
</div>

  <!-- All Facilities -->
  <div class="section section-we-do-2">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-8 col-md-offset-2">
          <div class="row text-center">
            <div class="title add-animation animation-1 mb-5">
              <h2>{{$data['title']}}</h2>
              <p>{!!($data['description'])!!}</p>
                  <div class="border-bottom-2" style="width: 300px;margin: auto;"></div>
            </div>
            @foreach($data['detail_list'] as $facility)
              <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3">
                <div class="card py-2 mb-3 border-bottom-2">
                  <div class="text-brown mb-1">
                     <img alt="{{ strip_tags(($facility['title'] ?? '') ?: (($facility['name'] ?? '') ?: (($facility['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" width="30" src="{{ \App\Support\Gambar::webp($facility['image_url'], 96) }}" height="30" style="height:auto" loading="lazy" >
                  </div>
                  <h4 class="mt-0 mb-0" role="heading" aria-level="3">{{$facility['name']}}</h4>
                </div>
              </div>
            @endForeach
          </div>
        </div>
      </div>
    </div>
</div>
@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip')
@stop
