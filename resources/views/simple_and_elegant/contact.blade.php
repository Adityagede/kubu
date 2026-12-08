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
@section('content')
<!-- top top section -->

<!-- top section -->
<div class="section section-header">
    <div class="bg-img w-100 top-section" style="background-image: url('{{ \App\Support\Gambar::url($data['image']) }}')"></div>
</div>

<div class="section section-contact-2" id="contact2">
    <div class="container" id="formstatus">
        <div class="title add-animation-stopped mb-5">
        <h2>Send us message</h2>
        <div class="separator-container">
            <div class="separator line-separator">✻</div>
        </div>
        </div>
        <div class="contact-form">
            <div class="row">
                <div class="col-md-3">
                    <div class="address add-animation-stopped animation-1">
                        @if($data['is_show_address'])
                        <h4 class="mt-0">Address</h4>
                        <p class="text-gray" >
                            {{$base['company']['address']}}
                        </p>
                        @endif
                        @if($data['is_show_phone'])
                        <h4>Phone</h4>
                        <p class="text-gray">{{$base['company']['phone']}}</p>
                        @endif
                        @if($data['is_show_email'])
                        <h4>Email</h4>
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
                                    <label>Your Full Name</label>
                                    <input type="text" name="fullname" placeholder="Michael Jordan" class="form-control" value="{{old('fullname')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group add-animation-stopped animation-2">
                                    <label>Your Email</label>
                                    <input type="text" name="email" placeholder="michael.j@gmail.com" class="form-control" value="{{old('email')}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group add-animation-stopped animation-3">
                                    <label>Subject</label>
                                    <input type="text" name="subject" placeholder="Say hi to you" class="form-control" value="{{old('subject')}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group add-animation-stopped animation-1">
                                    <textarea name="message" class="form-control" placeholder="Here you can write your nice text" rows="8">{{old('message')}}</textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="captcha">
                                    <span>
                                        <img alt="Captcha" src="{{captcha_src('flat')}}">
                                    </span>
                                    <button type="button" onclick="refresh()" class="btn btn-info"><i class="fa fa-refresh" id="refresh"></i></button>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group add-animation-stopped animation-3">
                                        <label for="captcha" class="bmd-label-floating">Type Captcha Here..</label>
                                        <input type="text" class="form-control" id="captcha" name="captcha" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div>
                                    <div class="col-md-2">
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
$("#btn_submit").click(function(){
    document.getElementById('btn_submit').innerHTML="Please wait..";
    document.getElementById('btn_submit').disabled=true;
    document.getElementById('btn_submit').style.backgroundColor="#434547";
    document.getElementById('contact-form').submit();
})
</script>
@stop