<!-- Navigation -->
{{-- Chat widget dimuat saat interaksi pertama pengunjung (lihat _partials/muat_nanti) --}}
<script type="text/muat-nanti" data-src="https://dksw6vf0i66fe.cloudfront.net/plugins/v1/chat-widget.js"></script>
<chat-widget webchat-key="5edeb719-f91a-473f-ae26-efe8bda98a5f"></chat-widget>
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
                @php $logo_uk = \App\Support\Gambar::ukuran($general_setting['logo']); @endphp
                <img src="{{ \App\Support\Gambar::webp($general_setting['logo'], $logo_uk[0] / $logo_uk[1] > 1.6 ? 480 : 240) }}" width="{{ max(1, (int) round(28 * $logo_uk[0] / $logo_uk[1])) }}" height="28" style="width:auto" alt="{{ ($general_setting['title'] ?? '') ?: ($company['name'] ?? '') }}">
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
                <li class="ml-5 booking-green" style="">
                    <a href="#" onclick="goto_be(false)" class="btn btn-black" style="margin: 0px !important;">
                        <p class="font-be">Book Now</p>
                    </a>
                </li>
            </ul>
        </div><!-- /.navbar-collapse -->
    </div>
</nav>
