<!-- footer -->
<footer class="footer footer-black footer-big footer-image img-responsive" style="background-color: transparent !important;    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;background-image: url({{ \App\Support\Gambar::url($general_setting['footer_image']) }})">
    <div class="container" style="z-index: 1020;">
        <div class="content">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-12 col-md-12 col-lg-3 col-xl-3 text-center text-sm-center text-md-center text-lg-left text-xl-left">
                    <h5>{{$general_setting['contact_detail_title']}}</h5>
                    <div class="row">
                        <div class="col-2">
                            <i class="material-icons">place</i>
                        </div>
                        <div class="col-10 text-white">
                            {{ $general_setting['use_custom_contact'] ? $general_setting['address'] : $company['address']}}
                        </div>
                    </div>
                    <hr>
                    @if($general_setting['use_custom_contact'])
                    <div class="row">
                        @foreach($general_setting['phone_list'] as $phone)
                        <div class="col-2">
                            <i class="material-icons">phone</i>
                        </div>
                        <div class="col-10 text-white">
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
                    <div class="row">
                        <div class="col-2">
                            <i class="material-icons">phone</i>
                        </div>
                        <div class="col-10 text-white">
                            {{$company['phone']}}
                        </div>
                    <hr>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-2">
                            <i class="material-icons text-white">email</i>
                        </div>
                        <div class="col-10">
                            <a class="text-white" href="mailto:{{ $general_setting['use_custom_contact'] ? $general_setting['email'] : $company['email']}}">{{ $general_setting['use_custom_contact'] ? $general_setting['email'] : $company['email']}}</a>
                        </div>
                    </div>
                    
                </div>
                @if(count($footer_menu)>0)
                    @foreach($footer_menu as $menu)
                        @if($loop->index < 3)
                        <div class="col-6 col-sm-6 col-md-3 col-lg-2 col-xl-2 text-center text-sm-center text-md-left text-lg-left text-xl-left">
                            <h5>{{$menu['title']}}</h5>
                            <ul class="links-vertical">
                                @if($menu['use_direct_page'])
                                    @foreach($menu['item_list'] as $menu_page)
                                    <li>
                                        <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu_page['type'],true),$menu_page['slug'])}}">{{$menu_page['title']}}</a>
                                    </li>
                                    @endforeach
                                    @if($menu['direct_page_use_button_show_all'])
                                    <li>
                                        <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu['item_list'][0]['type']))}}">SHOW ALL</a>
                                    </li>
                                    @endif
                                @else
                                    @foreach($menu['direct_url_multiple'] as $link_direct)
                                    <li>
                                        <a href="{{$link_direct['direct_url']}}">{{$link_direct['title']}}</a>
                                    </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        @if($loop->index == 2 and count($footer_menu) == 4)
                        <div class="col-6 col-sm-6 col-md-3 col-lg-2 col-xl-2 text-center text-sm-center text-md-left text-lg-left text-xl-left">
                            <h5>{{$footer_menu[3]['title']}}</h5>
                            <ul class="links-vertical">
                                @if($footer_menu[3]['use_direct_page'])
                                    @foreach($footer_menu[3]['item_list'] as $menu_page)
                                    <li>
                                        <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu_page['type'],true),$menu_page['slug'])}}"> {{$menu_page['title']}}</a>
                                    </li>
                                    @endforeach
                                    @if($footer_menu[3]['direct_page_use_button_show_all'])
                                    <li>
                                        <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu['item_list'][0]['type']))}}">SHOW ALL</a>
                                    </li>
                                    @endif
                                @else
                                    @foreach($footer_menu[3]['direct_url_multiple'] as $link_direct)
                                    <li>
                                        <a href="{{$link_direct['direct_url']}}">{{$link_direct['title']}}</a>
                                    </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        @endif
                        @endif
                    @endforeach
                @endif
    </div>
    <hr>
    <ul class="social-buttons justify-content-center" style="display:flex;">
        @if($general_setting['google_my_business_url']!='')
            @if($general_setting['google_my_business_url']!=null)
            <li class="mx-3">
            <a href="{{$general_setting['google_my_business_url']}}" class="btn btn-round btn-just-icon btn-google" data-toggle="tooltip" data-placement="top" title="Google My Business">
                <i class="fa fa-google"></i>
            </a>
            </li>
            @endif
        @endif
        @if($general_setting['facebook_url']!='')
            @if($general_setting['facebook_url']!= null)
            <li class="mx-3">
            <a href="https://www.facebook.com/{{$general_setting['facebook_url']}}" class="btn btn-round btn-just-icon btn-facebook" data-toggle="tooltip" data-placement="top" title="Facebook">
                <i class="fa fa-facebook"></i>
            </a>
            </li>
            @endif
        @endif
        @if($general_setting['instagram_url']!='')
            @if($general_setting['instagram_url']!=null)
            <li class="mx-3">
            <a href="{{$general_setting['instagram_url']}}" class="btn btn-round btn-just-icon btn-instagram" data-toggle="tooltip" data-placement="top" title="Instagram">
                <i class="fa fa-instagram"></i>
            </a>
            </li>
            @endif
        @endif
        @if($general_setting['youtube_url']!='')
            @if($general_setting['youtube_url']!=null)
            <li class="mx-3">
            <a href="{{$general_setting['youtube_url']}}" class="btn btn-round btn-just-icon btn-youtube" data-toggle="tooltip" data-placement="top" title="Youtube">
                <i class="fa fa-youtube"></i>
            </a>
            </li>
            @endif
        @endif
        @if($general_setting['tripadvisor_url']!='')
            @if($general_setting['tripadvisor_url']!=null)
            <li class="mx-3">
            <a href="{{$general_setting['tripadvisor_url']}}" class="btn btn-round btn-just-icon btn-tripadvisor" data-toggle="tooltip" data-placement="top" title="Tripadvisor">
                <i class="fa fa-tripadvisor"></i>
            </a>
            </li>
            @endif
        @endif
        @if($general_setting['whatsapp_no']!='')
            @if($general_setting['whatsapp_no']!=null)
            <li class="mx-3">
            <a href="https://wa.me/{{$general_setting['whatsapp_no']}}" class="btn btn-round btn-just-icon btn-whatsapp" data-toggle="tooltip" data-placement="top" title="Whatsapp">
                <i class="fa fa-whatsapp"></i>
            </a>
            </li>
            @endif
        @endif
    </ul>
    <div class="copyright pull-center mb-0 justify-content-center d-flex">
        <div class="pull-left">
            Copyright ©
            <script>
            document.write(new Date().getFullYear());
            </script> <a href="https://www.guestpro.id/">{{$company['name']}}</a>. All Rights Reserved. 
        </div>
        <div class="pull-right">
            <a href="https://www.guestpro.id/">GuestPro</a> - Integrated Tourism Solutions
        </div>
        <br>
    </div>
    </div>
</footer>
