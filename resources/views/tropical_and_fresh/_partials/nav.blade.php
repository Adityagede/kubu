<!-- navigation -->
<nav class="navbar navbar-color-on-scroll navbar-transparent fixed-top navbar-expand-lg" style="background-color:rgba(0,0,0,.66);"  color-on-scroll="100">
    <div class="container">
        <div class="navbar-translate">
            @if($general_setting['enable_nav_logo']==1)
                <a href="{{ route('home') }}" class="navbar-brand mr-0 py-2 px-2 d-inline-block align-middle">
                    <img alt="{{ ($general_setting['title'] ?? '') ?: ($company['name'] ?? ($base['company']['name'] ?? '')) }}" src="@isset($general_setting['logo']) {{ $general_setting['logo'] }} @endisset" height="28">
                </a>
              @endif
              @if($general_setting['enable_nav_title']==1)
                <a href="{{ route('home') }}" class="navbar-brand mr-0 py-2 px-2 d-inline-block align-middle">
                    @isset($title) {{$title}} @endisset
                </a>
              @endif
        <button class="navbar-toggler" type="button" data-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="sr-only">Toggle navigation</span>
            <span class="navbar-toggler-icon"></span>
            <span class="navbar-toggler-icon"></span>
            <span class="navbar-toggler-icon"></span>
        </button>
        </div>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                
            @foreach($navbars as $navbar)
            <li class="nav-item">
                <a href="{{$navbar['use_direct_page'] == 1 ? route(\App\Http\Controllers\HomeController::routeParser($navbar['direct_page'])) : $navbar['direct_url'] }}" class="nav-link text-uppercase">
                   {{$navbar['title']}}
                </a>
            </li>
            @endforeach
            <li class="nav-item">
                <a href="#" onclick="goto_be_quick()" class="nav-link text-uppercase">
                    <button type="button" class="btn g-btn-primary">Book now</button>
                </a>
            </li>
            </ul>
        </div>
    </div>
</nav>
<script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/new_be_script.js') }}"></script>
