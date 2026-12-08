<!DOCTYPE html>
<html>
<head>
    <title>Error Page</title>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <!-- Style -->
    <link href="{{ asset(config('guestpro.theme').'/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset(config('guestpro.theme').'/css/rubick.min.css') }}" rel="stylesheet"/>
    <!-- Custom CSS -->
    <link href="{{ asset(config('guestpro.theme').'/css/style.min.css') }}" rel="stylesheet"/>
    <!--     Fonts and icons     -->
    <link href="{{ asset(config('guestpro.theme').'/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Droid+Serif:400,700' rel='stylesheet' type='text/css'>
    <link href="{{ asset(config('guestpro.theme').'/css/fonts/pe-icon-7-stroke.min.css') }}" rel="stylesheet">
    <link href="{{ asset(config('guestpro.theme').'/css/fonts/Rubik-Fonts.css') }}" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Material+Icons" />
</head>
<body>
    <div class="section section-header">
        <div class="parallax pattern-image"> 
            <img alt="{{ strip_tags((($data['title'] ?? '') ?: (($data['name'] ?? '') ?: ($base['company']['name'] ?? ($company['name'] ?? ''))))) }}" src="{{ asset(config('guestpro.theme').'/img/rubik_background.jpg') }}"/>
            
            <div class="container"> 
                    <div class="content">
                    <h1>{{$err_code}}</h1>
                    <div class="separator-container">
                            <div class="separator line-separator">✻</div>
                        </div>
                    <h5>{{$err_reason}}</h5>
                </div>               
            </div>
        </div>
    </div>

    <script src="{{ asset(config('guestpro.theme').'/js/jquery-1.11.2.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset(config('guestpro.theme').'/js/bootstrap.js') }}" type="text/javascript"></script>
    <!--   file for adding vertical points where we activate the elements animation   -->
    <script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/jquery.waypoints.min.js') }}"></script>
    <!--  js library for devices recognition -->
    <script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/modernizr.js') }}"></script>
    <!--   file where we handle all the script from the Rubik page   -->
    <script type="text/javascript" src="{{ asset(config('guestpro.theme').'/js/rubick.min.js') }}"></script>
</body>
</html>