<!-- footer -->
<style type="text/css">
	.whatsapp-footer{
		position: fixed;
    right: 24px;
    bottom: 18px;
    z-index: 9;
	}
	.whatsapp-footer .box{
		display: block;
		margin-bottom: 6px;
	}
	.whatsapp-footer img{
		width: 46px;
    z-index: 9;
    border-radius: 100%;
    position: relative;
    border:2px solid #fff;
	}
	.whatsapp-footer .label{
		background-color: #222;
		padding: 10px 18px 10px 18px;
		border-top-right-radius: 16px;
    border-bottom-right-radius: 16px;
    margin-left: -14px;
    text-align: left;
    height: 36px;
	}
	.whatsapp-footer .label2{
		background-color: #222;
		padding: 3px 18px 10px 18px;
		border-top-right-radius: 16px;
    border-bottom-right-radius: 16px;
    margin-left: -14px;
    text-align: left;
    height: 36px;
	}
	.whatsapp-footer .label2 h5{
		font-size: 14px;
		color: #fff;
	}

</style>
<div class="whatsapp-footer">
	<a href="https://wa.me/{{$general_setting['whatsapp_no']}}" target="_blank">
		<div class="box">
			<div class="d-inline-block">
				<img alt="WhatsApp" src="{{ asset('simple_and_elegant/img/whatsapp.png') }}" class="img">
			</div>
			<div class="d-inline-block label">
	      <h5 class="my-0">WhatsApp</h5>
			</div>
		</div>
	</a>
	
	
	
</div>
<footer class="footer footer-big footer-transparent bg-img" id="footerTrigger" style="background-image: url({{ \App\Support\Gambar::url($general_setting['footer_image']) }});">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                <div class="info add-animation-stopped animation-1">
                    <h5 class="title">{{$general_setting['contact_detail_title']}}</h5>
                    <div class="row small pb-3 mb-3 border-bottom-1 border-gray">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                            <i class="fa fa-map-marker"></i> 
                        </div>
                        <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10">
                            {{ $general_setting['use_custom_contact'] ? $general_setting['address'] : $company['address']}}
                        </div>
                    </div>
                    @if($general_setting['use_custom_contact'])
                    <div class="row small pb-3 mb-3 border-bottom-1 border-gray">
                        @foreach($general_setting['phone_list'] as $phone)
                            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                <i class="fa fa-phone"></i> 
                            </div>
                            <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10">
                                {{$phone['title']}} : <br>
                                {{$phone['subtitle']}} <br>
                                {{$phone['phone']}} 
                            </div>
                            @if(count($general_setting['phone_list']) != $loop->index+1)
                            <span class="col-xs-12 my-2"></span>
                            @endif
                        @endforeach
                    </div>
                    @else
                    <div class="row small pb-3 mb-3 border-bottom-1 border-gray">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                            <i class="fa fa-phone"></i> 
                        </div>
                        <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10">
                            Phone : <br>
                            {{$company['phone']}}<br> 
                        </div>
                    </div>
                    @endif
                    <div class="row small pb-3 mb-3 border-bottom-1 border-gray">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                            <i class="fa fa-envelope"></i> 
                        </div>
                        <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10">
                            {{ $general_setting['use_custom_contact'] ? $general_setting['email'] : $company['email']}}
                        </div>
                    </div>
                </div>
            </div>

            @if(count($footer_menu)>0)
                @foreach($footer_menu as $menu)
                    @if($loop->index < 3)
                    <div class="col-xs-6 col-sm-3 col-md-2 col-lg-2">
                        <div class="info add-animation-stopped animation-2">
                            <h5 class="title">{{$menu['title']}}</h5>
                            <nav>
                                <ul>
                                    @if($menu['use_direct_page'])
                                        @foreach($menu['item_list'] as $menu_page)
                                            <li>
                                                <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu_page['type'],true),$menu_page['slug'])}}">
                                                    {{$menu_page['title']}}
                                                </a>
                                            </li>
                                        @endforeach
                                        @if($menu['direct_page_use_button_show_all'])
                                            <li class="mt-2">
                                                <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu['item_list'][0]['type']))}}">SHOW ALL</a>.
                                            </li>
                                        @endif
                                    @else
                                        @foreach($menu['direct_url_multiple'] as $link_direct)
                                            <li>
                                                <a href="{{$link_direct['direct_url']}}">
                                                    {{$link_direct['title']}}
                                                </a>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </nav>
                            @if($loop->index == 2 and count($footer_menu) == 4)
                            <h5 class="title">{{$footer_menu[3]['title']}}</h5>
                            <nav>
                                <ul>
                                    @if($footer_menu[3]['use_direct_page'])
                                        @foreach($footer_menu[3]['item_list'] as $menu_page)
                                            <li>
                                                <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu_page['type'],true),$menu_page['slug'])}}">
                                                    {{$menu_page['title']}}
                                                </a>
                                            </li>
                                        @endforeach
                                        @if($footer_menu[3]['direct_page_use_button_show_all'])
                                            <li class="mt-2">
                                                <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu['item_list'][0]['type']))}}">SHOW ALL</a>
                                            </li>
                                        @endif
                                    @else
                                        @foreach($footer_menu[3]['direct_url_multiple'] as $link_direct)
                                            <li>
                                                <a href="{{$link_direct['direct_url']}}">
                                                    {{$link_direct['title']}}
                                                </a>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </nav>
                            @endif
                        </div>
                    </div>
                    @endif
                @endforeach
            @endif
            <div class="col-xs-6 col-sm-3 col-md-2 col-lg-2">
                <div class="info add-animation-stopped animation-4">
                    <h5 class="title">{{$general_setting['social_media_title']}}</h5>
                    <nav>
                        <ul>
                            @if($general_setting['facebook_url']!='')
                                @if($general_setting['facebook_url']!= null)
                                <li>
                                    <a target="_blank" href="https://www.facebook.com/{{$general_setting['facebook_url']}}" class="btn btn-social btn-facebook btn-simple">
                                        <i class="fa fa-facebook-square"></i> Facebook
                                    </a>
                                </li>
                                @endif
                            @endif
                            @if($general_setting['youtube_url']!='')
                                @if($general_setting['youtube_url']!=null)
                                <li>
                                    <a target="_blank" href="{{$general_setting['youtube_url']}}" class="btn btn-social btn-youtube btn-simple">
                                        <i class="fa fa-youtube"></i> Youtube
                                    </a>
                                </li>
                                @endif
                            @endif
                            @if($general_setting['instagram_url']!='')
                                @if($general_setting['instagram_url']!=null)
                                <li>
                                    <a target="_blank" href="https://www.instagram.com/{{$general_setting['instagram_url']}}" class="btn btn-social btn-instagram btn-simple">
                                        <i class="fa fa-instagram"></i> Instagram
                                    </a>
                                </li>
                                @endif
                            @endif
                            @if($general_setting['google_my_business_url']!='')
                                @if($general_setting['google_my_business_url']!=null)
                                <li>
                                    <a target="_blank" href="{{$general_setting['google_my_business_url']}}" class="btn btn-social btn-reddit btn-simple">
                                        <i class="fa fa-linkedin"></i> Linkedin
                                    </a>
                                </li>
                                @endif
                            @endif
                            @if($general_setting['tripadvisor_url']!='')
                                 @if($general_setting['tripadvisor_url']!=null)
                                <li>
                                    <a target="_blank" href="{{$general_setting['tripadvisor_url']}}" class="btn btn-social btn-tripadvisor btn-simple">
                                        <i class="fa fa-tripadvisor"></i> Tripadvisor
                                    </a>
                                </li>
                                @endif
                            @endif
                            @if($general_setting['whatsapp_no']!='')
                                @if($general_setting['whatsapp_no']!=null)
                                <li>
                                    <a target="_blank" href="https://wa.me/{{$general_setting['whatsapp_no']}}" class="btn btn-social btn-whatsapp btn-simple">
                                        <i class="fa fa-whatsapp"></i> Whatsapp
                                    </a>
                                </li>
                                @endif
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <hr>
        <div class="copyright">
            Copyright ©
            <script>
            document.write(new Date().getFullYear());
            </script> <a href="https://www.guestpro.id/">{{$company['name']}}</a>. All Rights Reserved.
            <a href="https://www.guestpro.id/">GuestPro</a> - Integrated Tourism Solutions
        </div>
    </div>
</footer>