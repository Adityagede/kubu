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
<!-- top top section -->
<div class="w-100 d-block bg-img" style="background-image:url('{{ \App\Support\Gambar::url($data['image']) }}');height:300px;"></div>

<!-- Contact Us -->
<div class="container-fluid mb-5" id="formstatus">
    <div class="row justify-content-center">
    <div class="col-md-10">
        <div class="main main-raised">
        <div class="p-5">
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
            <h3 class="title">Send us message</h3>
            <div class="row">
            <div class="col-md-6">
                <p class="description">Thank you for your interest. Please complete the form below to send us feedback and we will reply as soon as possible!</p>
                <form route="{{ route('contact.store') }}" role="form" id="contact-form" method="POST">
                @csrf
                <div class="form-group bmd-form-group">
                    <label for="name" class="bmd-label-floating">Full name</label>
                    <input type="text" class="form-control" id="name" name="fullname" value="{{old('fullname')}}">
                </div>
                <div class="form-group bmd-form-group">
                    <label for="exampleInputEmails" class="bmd-label-floating">Email address</label>
                    <input type="email" class="form-control" id="exampleInputEmails" name="email" value="{{old('email')}}">
                    <span class="bmd-help">We'll never share your email with anyone else.</span>
                </div>
                <div class="form-group bmd-form-group">
                    <label for="subject" class="bmd-label-floating">Subject</label>
                    <input type="text" class="form-control" id="subject" name="subject" value="{{old('subject')}}">
                </div>
                <div class="form-group label-floating bmd-form-group">
                    <label class="form-control-label bmd-label-floating" for="message"> Your message</label>
                    <textarea class="form-control" rows="6" id="message" name="message">{{old('message')}}</textarea>
                </div>
                <div class="captcha">
                    <span>
                        <img alt="Captcha" src="{{captcha_src('flat')}}">
                    </span>
                    <button type="button" onclick="refresh()" class="btn btn-info"><i class="fa fa-refresh" id="refresh"></i></button>
                </div>
                <div class="form-group bmd-form-group">
                    <label for="captcha" class="bmd-label-floating">Type Captcha Here..</label>
                    <input type="text" class="form-control" id="captcha" name="captcha" value="{{old('captcha')}}">
                </div>
                <div class="submit text-center">
                    <input type="submit" id="btn_submit" class="btn g-btn-primary" value="Contact Us">
                </div>
                </form>
            </div>
            <div class="col-md-4 ml-auto">
                @if($data['is_show_address'])
                <div class="info info-horizontal pt-0">
                <div class="icon g-text-primary">
                    <i class="material-icons">pin_drop</i>
                </div>
                <div class="description">
                    <h4 class="info-title">Find us at the office</h4>
                    <p>  {{$base['company']['address']}}
                    </p>
                </div>
                </div>
                @endif
                @if($data['is_show_phone'])
                <div class="info info-horizontal pt-0">
                <div class="icon g-text-primary">
                    <i class="material-icons">phone</i>
                </div>
                <div class="description">
                    <h4 class="info-title">Give us a ring</h4>
                    <p> {{$base['company']['phone']}}</p>
                </div>
                </div>
                @endif
                @if($data['is_show_email'])
                <div class="info info-horizontal pt-0 pb-0">
                <div class="icon g-text-primary">
                    <i class="material-icons">email</i>
                </div>
                <div class="description">
                    <h4 class="info-title">Mail Me</h4>
                    <p> {{$base['company']['email']}}
                    </p>
                </div>
                </div>
                @endif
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
<script type="text/javascript">
function refresh() {
        console.log('Alhamdulillah.. :)');
      $.ajax({
         type:'GET',
         url:'refreshcaptcha',
         success:function(data){
            $(".captcha span img").attr('src',data.captcha);
         }
      });
    
}
$("#btn_submit").click(function(){
    document.getElementById('btn_submit').value="Please wait..";
    document.getElementById('btn_submit').disabled=true;
    document.getElementById('contact-form').submit();
})
</script>
@stop