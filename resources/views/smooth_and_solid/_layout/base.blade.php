<!doctype html>
<html lang="en">
  <head>
    <!-- title icon -->
    <link rel="icon" type="image/png" href="{{ $base['general_setting']['favicon'] }}">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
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
          echo('--'.$color_setting['code'].':'.\App\Support\Warna::kontras($color_setting['color']).';');
        }
        ?>
      }
    </style>
    <!-- Font utama: teks langsung tampil dengan font cadangan, lalu diganti -->
    <style>
      @font-face{font-family:'Verlag-Book';src:url('{{ asset(config('guestpro.theme').'/fonts/Verlag-Book/Verlag-Book.woff') }}') format('woff'),url('{{ asset(config('guestpro.theme').'/fonts/Verlag-Book/Verlag-Book.ttf') }}') format('truetype');font-weight:normal;font-style:normal;font-display:swap}
      @font-face{font-family:'Verlag-Book';src:url('{{ asset(config('guestpro.theme').'/fonts/Verlag-Book/Verlag-Bold.woff') }}') format('woff'),url('{{ asset(config('guestpro.theme').'/fonts/Verlag-Book/Verlag-Bold.ttf') }}') format('truetype');font-weight:bold;font-style:normal;font-display:swap}
      @font-face{font-family:'Slim-Joe';src:url('{{ asset(config('guestpro.theme').'/fonts/Slim-Joe/Slim-Joe.woff') }}') format('woff'),url('{{ asset(config('guestpro.theme').'/fonts/Slim-Joe/Slim-Joe.ttf') }}') format('truetype');font-weight:normal;font-style:normal;font-display:swap}
    </style>
    <!-- Style -->
    <link href="{{ \App\Support\Aset::url(config('guestpro.theme').'/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ \App\Support\Aset::url(config('guestpro.theme').'/css/rubick.min.css') }}" rel="stylesheet"/>
    <!-- Custom CSS -->
    <link href="{{ \App\Support\Aset::url(config('guestpro.theme').'/css/style.min.css') }}" rel="stylesheet"/>
    <link href="{{ \App\Support\Aset::url(config('guestpro.theme').'/css/perbaikan.css') }}" rel="stylesheet"/>
    @yield('custom_css')
    <!--     Fonts and icons (tidak menahan tampilan)     -->
    @include(config('guestpro.theme').'._partials.css_async', ['href' => \App\Support\Aset::url(config('guestpro.theme').'/css/font-awesome.min.css')])
    @include(config('guestpro.theme').'._partials.css_async', ['href' => \App\Support\Aset::url(config('guestpro.theme').'/css/fonts/pe-icon-7-stroke.min.css')])
    @include(config('guestpro.theme').'._partials.css_async', ['href' => 'https://fonts.googleapis.com/css?family=Droid+Serif:400,700|Material+Icons&display=swap'])
    @if($base['general_setting']['use_custom_css'])
    <style>
      {!!$base['general_setting']['custom_css']!!}
    </style>
    @endif
  </head>
  <body id="skrollr-body">
    @include(config('guestpro.theme').'._partials.nav',[
      'company'=> $base['company'],
      'navbars'=> $base['navbar'],
      'general_setting'=>$base['general_setting']
      ])
    <div class="wrapper" role="main">
      @yield('content')
    </div>
     @include(config('guestpro.theme').'._partials.footer',[
      'general_setting'=>$base['general_setting'],
      'footer_menu'=>$base['footer'],
      'company'=>$base['company']
      ])
    @include(config('guestpro.theme').'._partials.muat_nanti')
    @yield('custom_js')
  </body>
</html>