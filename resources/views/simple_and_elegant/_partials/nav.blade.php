<!-- Navigation -->
<nav class="navbar navbar-default navbar-transparent navbar-fixed-top p-0" role="navigation">
    <div class="container-fluid pl-5 ">
        <div class="navbar-header">
            <button id="menu-toggle" type="button" class="navbar-toggle" data-toggle="collapse" data-target="#example">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar bar1"></span>
                <span class="icon-bar bar2"></span>
                <span class="icon-bar bar3"></span>
            </button>
            @if($general_setting['enable_nav_logo']==1)
            <a href="{{ route('home') }}" class="navbar-brand py-3 px-3" style="display: table;">
                <img src="{{ $general_setting['logo'] }}" height="28" alt="{{ ($general_setting['title'] ?? '') ?: ($company['name'] ?? '') }}">
            </a>
            @endif
            @if($general_setting['enable_nav_title']==1)
            <a href="{{ route('home') }}" class="navbar-brand py-3 px-3" style="display: table;">
                {{$company['name']}}
            
            </a>
            @endif
        </div>

        <div class="collapse navbar-collapse" >
            <ul class="nav navbar-nav navbar-right navbar-uppercase pl-5 pad-right">
                @foreach($navbars as $navbar)
                    <li>
                        <a href="{{ 
                            $navbar['use_direct_page'] == 1 ? route(\App\Http\Controllers\HomeController::routeParser($navbar['direct_page'])) : $navbar['direct_url'] }}">
                            {{$navbar['title']}}
                        </a>
                    </li>
                @endforeach   
                <li>
                    <a href="https://wa.me/{{$general_setting['whatsapp_no']}}" target="_blank" style="padding: 5px  !important;">
                    <div class="d-inline-block">
        				<img alt="WhatsApp" src="{{ asset('smooth_and_solid/img/whatsapp.png') }}" class="img" style="width: 24px;">
        			</div>
        			<div class="d-inline-block label2">
        	      <h5 class="my-2" style="text-transform: uppercase;font-size: 13px;letter-spacing: 1px;font-weight: 600;">Whatsapp Us</h5>
        			</div>
        			</a>
                </li>
                <li class="ml-5 booking-green" style="">
                    <a href="#" onclick="goto_be(false)" class="btn btn-black" style="margin: 0px !important;">
                        <p class="font-be text-white mb-0">Book Now</p>
                    </a>
                </li>
            </ul>
        </div><!-- /.navbar-collapse -->
    </div>
</nav>
<style>
    .navbar .navbar-nav>li>a.btn{
        padding:23px 36px!important
    }
    .font-be{
        font-weight:bold;
    }
    .btn.btn-black:hover{
       background-color: var(--secondary-color)!important;
    }
</style>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/new_be_script.js') }}"></script>