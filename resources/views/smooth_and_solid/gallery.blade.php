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

<div class="section section-we-made-3 section-with-hover">
    <div class="title add-animation-stopped mb-3">
        <h2 class="pb-2">{{$data['title']}}</h2>
            <div class="border-bottom-2"></div>
            <p>{!!($data['description'])!!}</p>
    </div>
    <div class="container" id="accordion">
    <!-- category -->
    @foreach($list as $index => $list_gallery)
        @if(count($list) !== 0)
            <div class="w-100">
                <!-- caption -->
                <div class="w-100 d-table mb-2 pb-2">
                <div class="w-100 d-table" data-toggle="collapse" data-parent="#accordion" href="#{{$list_gallery['id']}}" style="cursor: pointer;">
                    <h3 class="d-inline-block align-middle float-left my-0">{{$list_gallery['title']}}</h3>
                    <div class="d-inline-block align-middle float-right mt-1 text-brown">
                    <i class="material-icons">expand_more</i>
                    </div>
                </div>
                <span class="w-100 d-block mt-2" style="height: 2px; background-color: #dad7d7 !important;"></span>
                </div>
                <div class="container-fluid collapse in mb-3" id="{{$list_gallery['id']}}">
                <!-- image -->
                    <div class="row">
                        @foreach($list_gallery['image_list'] as $image_gallery)
                            <div class="col-xs-12 col-sm-16 col-md-4 col-lg-4">
                                <div class="project add-animation-stopped animation-1">
                                    @include(config('guestpro.theme').'._partials.foto', ['src' => $image_gallery['image_url'], 'alt' => $image_gallery['title'], 'kelas' => 'w-100 gallery-img', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1200px) 50vw, 570px', 'lebar' => [480, 640, 800, 1200]])
                                    <a class="over-area color-2" href="{{ \App\Support\Gambar::webp($image_gallery['image_url'], 1600) }}" onClick="rubik.showModal(this);return false;" data-target="project_{{$image_gallery['id']}}">
                                        <div class="content">
                                            <h4 role="heading" aria-level="4">{{$image_gallery['title']}}</h4>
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
                    <img alt="{{ strip_tags(($image_gallery['title'] ?? '') ?: (($image_gallery['name'] ?? '') ?: (($image_gallery['caption'] ?? '') ?: (($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))))) }}" src="{{ \App\Support\Gambar::webp($image_gallery['image_url'], 800) }}" srcset="{{ \App\Support\Gambar::srcset($image_gallery['image_url']) }}" sizes="(max-width: 992px) 100vw, 750px" loading="lazy" class="w-100">
                </div>
                </div>
            </div>
            </div>
        </div>
        @endforeach
    @endforeach
@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip')
@stop
