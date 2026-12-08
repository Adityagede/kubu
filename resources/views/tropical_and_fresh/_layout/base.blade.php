<!doctype html>
<html lang="en">
  <head>
    <!-- title icon -->
    <link rel="icon" type="image/png" href="{{ $base['general_setting']['favicon'] }}">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <!-- SEO: judul, deskripsi, canonical, Open Graph, Twitter, schema dasar -->
    @include(config('guestpro.theme').'._partials.seo')
    @if($base['general_setting']['use_custom_header_code'])
      {!!$base['general_setting']['custom_header_code']!!}
    @endif
    <!-- dynamic color options -->
    <style>
      :root{
        <?php
        foreach($base['general_setting']['color_setting'] as $color_setting){
          echo('--'.$color_setting['code'].':'.$color_setting['color'].';');
        }
        ?>
      }
    </style>
    <!-- Style -->
    <link href="{{ asset(config('guestpro.theme').'/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset(config('guestpro.theme').'/css/rubick.min.css') }}" rel="stylesheet"/>
    <!-- Custom CSS -->
    <link href="{{ asset(config('guestpro.theme').'/css/style.min.css') }}" rel="stylesheet"/>
    <!-- Material Kit CSS -->
    <link href="{{ asset(config('guestpro.theme').'/css/material-kit.css?v=2.1.1') }}" rel="stylesheet" />
    @yield('custom_css')
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
    <link href="{{ asset(config('guestpro.theme').'/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Droid+Serif:400,700' rel='stylesheet' type='text/css'>
    <link href="{{ asset(config('guestpro.theme').'/css/fonts/pe-icon-7-stroke.min.css') }}" rel="stylesheet">
    <link href="{{ asset(config('guestpro.theme').'/css/fonts/Rubik-Fonts.css') }}" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Material+Icons" />
    @if($base['general_setting']['use_custom_css'])
    <style>
      {!!$base['general_setting']['custom_css']!!}
    </style>
    @endif
    
    
    <!--Script PopUp-->
    <script defer src="https://guestapps.guestpro.co.id/static/widgets/be-cart-widget.js"></script>
  <script>
    window.addEventListener('DOMContentLoaded', function () {
      BeCartWidget.init({
        bridgeUrl: 'https://guestapps.guestpro.co.id/static/embeds/cart-bridge.html',
        allowedBridgeOrigin: 'https://guestapps.guestpro.co.id',
        companyId: 'f1d6ef5b-d62d-41f3-9c30-be5d546ed53d'
      });
    })
  </script>
    
  </head>
  <body id="skrollr-body">
    @include(config('guestpro.theme').'._partials.nav',[
      'company'=> $base['company'],
      'navbars'=> $base['navbar'],
      'general_setting'=>$base['general_setting']
      ])
    <div class="wrapper">
      @yield('content')
    </div>
     @include(config('guestpro.theme').'._partials.footer',[
      'general_setting'=>$base['general_setting'],
      'footer_menu'=>$base['footer'],
      'company'=>$base['company']
      ])
    @yield('custom_js')
  </body>
</html>