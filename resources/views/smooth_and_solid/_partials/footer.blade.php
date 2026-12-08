<!-- footer -->
<footer class="footer footer-big footer-transparent bg-img" id="footerTrigger" data-bg="{{ \App\Support\Gambar::webp($general_setting['footer_image'], 1600) }}" data-bg-hp="{{ \App\Support\Gambar::webp($general_setting['footer_image'], 800) }}">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                <div class="info add-animation-stopped animation-1">
                    <h5 class="title" role="heading" aria-level="2">{{$general_setting['contact_detail_title']}}</h5>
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
                            <h5 class="title" role="heading" aria-level="2">{{$menu['title']}}</h5>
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
                                                <a href="{{route(\App\Http\Controllers\HomeController::routeParser($menu['item_list'][0]['type']))}}">SHOW ALL</a>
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
                            <h5 class="title" role="heading" aria-level="2">{{$footer_menu[3]['title']}}</h5>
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
                    <h5 class="title" role="heading" aria-level="2">{{$general_setting['social_media_title']}}</h5>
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

    <div class="floating-chat-info" id="chatInfo" style="display: none;width: 0;">
        <div class="closed" id="closeChatInfo">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.0996 4.65711L13.0421 3.59961L8.84961 7.79211L4.65711 3.59961L3.59961 4.65711L7.79211 8.84961L3.59961 13.0421L4.65711 14.0996L8.84961 9.90711L13.0421 14.0996L14.0996 13.0421L9.90711 8.84961L14.0996 4.65711Z" fill="#222222"/>
                <path d="M14.0996 4.65711L13.0421 3.59961L8.84961 7.79211L4.65711 3.59961L3.59961 4.65711L7.79211 8.84961L3.59961 13.0421L4.65711 14.0996L8.84961 9.90711L13.0421 14.0996L14.0996 13.0421L9.90711 8.84961L14.0996 4.65711Z" fill="black" fill-opacity="0.2"/>
             </svg>
        </div>
      <div class="text" id="closeChatInfo">
          <span>Let me know if you need help</span>
      </div>  
    </div>

    <!--<div class="floating-chat">-->
        <!-- Floating WhatsApp -->
    <!--<a href="https://wa.me/6281330673501?text=Let%20me%20know%20what%20can%20i%20help%20you" -->
    <!--   target="_blank" -->
    <!--   id="wa-floating">-->
    <!--   <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">-->
    <!--        <g clip-path="url(#clip0_18348_36507)">-->
    <!--        <path d="M12.003 0H11.997C5.3805 0 0 5.382 0 12C0 14.625 0.846 17.058 2.2845 19.0335L0.789 23.4915L5.4015 22.017C7.299 23.274 9.5625 24 12.003 24C18.6195 24 24 18.6165 24 12C24 5.3835 18.6195 0 12.003 0ZM18.9855 16.9455C18.696 17.763 17.547 18.441 16.6305 18.639C16.0035 18.7725 15.1845 18.879 12.4275 17.736C8.901 16.275 6.63 12.6915 6.453 12.459C6.2835 12.2265 5.028 10.5615 5.028 8.8395C5.028 7.1175 5.9025 6.279 6.255 5.919C6.5445 5.6235 7.023 5.4885 7.482 5.4885C7.6305 5.4885 7.764 5.496 7.884 5.502C8.2365 5.517 8.4135 5.538 8.646 6.0945C8.9355 6.792 9.6405 8.514 9.7245 8.691C9.81 8.868 9.8955 9.108 9.7755 9.3405C9.663 9.5805 9.564 9.687 9.387 9.891C9.21 10.095 9.042 10.251 8.865 10.47C8.703 10.6605 8.52 10.8645 8.724 11.217C8.928 11.562 9.633 12.7125 10.671 13.6365C12.0105 14.829 13.0965 15.21 13.485 15.372C13.7745 15.492 14.1195 15.4635 14.331 15.2385C14.5995 14.949 14.931 14.469 15.2685 13.9965C15.5085 13.6575 15.8115 13.6155 16.1295 13.7355C16.4535 13.848 18.168 14.6955 18.5205 14.871C18.873 15.048 19.1055 15.132 19.191 15.2805C19.275 15.429 19.275 16.1265 18.9855 16.9455Z" fill="white"/>-->
    <!--        </g>-->
    <!--        <defs>-->
    <!--        <clipPath id="clip0_18348_36507">-->
    <!--        <rect width="24" height="24" fill="white"/>-->
    <!--        </clipPath>-->
    <!--        </defs>-->
    <!--    </svg>-->
    <!--    <span>Chat with AI Assistant</span>-->
    <!--</a>-->
    <!--</div>-->
</footer>
<style>
.floating-chat {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 9999;
  background: var(--secondary-color) !important;
  border-radius: 100px;
  padding: 10px 16px;
/*  box-shadow: 0 4px 6px rgba(0,0,0,0.2);*/
  transition: transform 0.3s ease;
  height: 40px;
}
.floating-chat span{
    color: #fff;
    position: relative;
      top: -9px;
      left: 1px;
      letter-spacing: 0.5px;
}

.floating-chat svg{
    position: relative;
  top: -2px;
  width: 19px;
}
.floating-chat:hover {
    transform: scale(1.1);
}
.floating-chat-info {
  transition: transform 0.3s ease;
    cursor: pointer;
}
.floating-chat-info .closed {
    position: fixed;
  bottom: 70px;
  right: 232px;
  z-index: 9999;
  background: #fff;
  border-radius: 100px;
  color: #222;
  font-size: 13px;
  padding: 10px;
  width: 40px;
  height: 40px;
  box-shadow: 0 0 26px 0px rgba(29, 30, 32, 0.15);
}
.floating-chat-info .closed svg{
  position: relative;
  top: 2px;
  left: 1px;
}
.floating-chat-info .text {
  position: fixed;
  bottom: 70px;
  right: 20px;
  z-index: 9999;
  background: #fff;
  border-radius: 100px;
  color: #222;
  font-size: 14px;
  letter-spacing: 0.5px;
  padding: 10px 16px;
  box-shadow: 0 0 26px 0px rgba(29, 30, 32, 0.15);
  transition: transform 0.3s ease;
  height: 40px;
  font-family: Verlag-Book,"Helvetica Neue",Helvetica,Arial,sans-serif !important;
}
</style>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const chatInfo = document.getElementById("chatInfo");
    const closeBtn = document.getElementById("closeChatInfo");

    // Tampilkan 5 detik setelah chat mulai dimuat
    window.addEventListener("muat-nanti", () => setTimeout(() => {
        chatInfo.style.display = "flex";
        chatInfo.style.width = "auto";
    }, 5000), { once: true });

    // Klik tombol close untuk hide
    closeBtn.addEventListener("click", () => {
        chatInfo.style.display = "none";
    });
});
</script>