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
   
{{-- reCAPTCHA dimuat saat interaksi pertama, jauh sebelum form bisa dikirim --}}
<script type="text/muat-nanti" data-src="https://www.google.com/recaptcha/api.js"></script>
<!-- top top section -->
<!-- top section -->
<div class="section section-header">
  @include(config('guestpro.theme').'._partials.foto', ['src' => $data['image'], 'alt' => $data['title'] ?? '', 'kelas' => 'w-100 top-section', 'prioritas' => true])
</div>
<!-- top section -->

<div class="section section-contact-2" id="contact2">
    <div class="container" id="formstatus">
        <div class="title add-animation-stopped mb-5">
        <h2>Send us message</h2>
        <div class="border-bottom m-auto" style="width: 30%;"></div>
        </div>
        <div class="contact-form">
            <div class="row">
                <div class="col-md-3">
                    <div class="address add-animation-stopped animation-1">
                        @if($data['is_show_address'])
                        <h4 class="mt-0" role="heading" aria-level="3">Address</h4>
                        <p class="text-gray" >
                            {{$base['company']['address']}}
                        </p>
                        @endif
                        @if($data['is_show_phone'])
                        <h4 role="heading" aria-level="3">Phone</h4>
                        <p class="text-gray">{{$base['company']['phone']}}</p>
                        @endif
                        @if($data['is_show_email'])
                        <h4 role="heading" aria-level="3">Email</h4>
                        <a href="mailto:{{$base['company']['email']}}">
                            <p class="text-gray">{{$base['company']['email']}}</p>
                        </a>
                        @endif
                    </div>
                </div>
                <div class="col-md-8 col-md-offset-1">
                    <div class="row">
                        @if(count($errors)!=0 && json_decode($errors)->submit_status->error==true)
                        <div class="col-md-12 badge alert alert-danger alert-block" role="alert">
                            Send Message Failed, {{json_decode($errors)->submit_status->message}}!
                        </div>
                        @elseif(count($errors)!=0 && json_decode($errors)->submit_status->error==false)
                        <div class="col-md-12 badge alert alert-success alert-block" role="alert">
                            Send Message Success!
                        </div>
                        @endif
                    </div>
                    <form action="{{ route('contact.store') }}" role="form" id="contact-form" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group add-animation-stopped animation-1">
                                    <label for="cf_fullname">Your Full Name</label>
                                    <input type="text" id="cf_fullname" name="fullname" placeholder="Michael Jordan" class="form-control" value="{{old('fullname')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group add-animation-stopped animation-2">
                                    <label for="cf_email">Your Email</label>
                                    <input type="text" id="cf_email" name="email" placeholder="michael.j@gmail.com" class="form-control" value="{{old('email')}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group add-animation-stopped animation-3">
                                    <label for="cf_subject">Subject</label>
                                    <input type="text" id="cf_subject" name="subject" placeholder="Say hi to you" class="form-control" value="{{old('subject')}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group add-animation-stopped animation-1">
                                    <textarea name="message" aria-label="Message" class="form-control" placeholder="Here you can write your nice text" rows="8">{{old('message')}}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div>
                                  <div class="g-recaptcha" data-sitekey="{{$base['general_setting']['g_captcha_site_key']}}"></div>
                                    <div class="col-md-2 col-md-offset-5"> 
                                        <button type="submit" id="btn_submit" class="btn btn-lg btn-black btn-contact">
                                        SEND <i class="fa fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if($data['is_show_maps'])
<div class="section section-header" style="background-color: #f4f4f4">
    <div class="w-100" style="background-color: #f4f4f4">
        <iframe class="w-100" title="Map" loading="lazy" src="{{ ($base['company']['location_embed_map'] ?? '') ?: (($base['general_setting']['google_maps_url'] ?? '') ?: ((!empty($base['company']['latitude']) && !empty($base['company']['longitude'])) ? 'https://maps.google.com/maps?q='.$base['company']['latitude'].','.$base['company']['longitude'].'&z=15&output=embed' : '')) }}" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
        <!-- <iframe class="w-100" src="{{'https://maps.google.com/maps?q='.$base['company']['latitude'].','.$base['company']['longitude'].'&z=15&output=embed'}}" height="450" frameborder="0" style="border:0" allowfullscreen></iframe> -->
    </div>
</div>
@endif

@stop
@section('custom_js')
@include(config('guestpro.theme').'._partials.skrip')
<script type="text/javascript">
function refresh() {
      $.ajax({
         type:'GET',
         url:'refreshcaptcha',
         success:function(data){
            $(".captcha span img").attr('src',data.captcha);
         }
      });
    
}
document.addEventListener("DOMContentLoaded", function(){
$("#btn_submit").click(function(){
    document.getElementById('btn_submit').innerHTML="Please wait..";
    document.getElementById('btn_submit').disabled=true;
    document.getElementById('btn_submit').style.backgroundColor="#434547";
    document.getElementById('contact-form').submit();
})
})
</script>
@stop
