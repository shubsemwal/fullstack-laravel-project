<!DOCTYPE html>
<html lang="en" class="no-js">

<!-- Mirrored from separateweb.com/niwax--template/app-development.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 05 Dec 2025 08:21:48 GMT -->

<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'COFE Solutions')</title>
    {{-- <meta name="description" content="Creative Agency, Marketing Agency Template">
    <meta name="keywords" content="Creative Agency, Marketing Agency">
    <meta name="author" content="rajesh-doot"> --}}
    <meta name="description"
    content="{{ $metaDescription ?? 'COFE Solutions - Your partner in OEM and ODM services for networking devices, security systems, and solar-powered solutions.' }}">
    <meta name="keywords"
        content="{{ $metaKeywords ?? 'Cofe Solution, Camera, CCtv Camera, Camera manufacturers India, OEM ODM manufacturers India, Wi-Fi router OEM ODM services, CCTV ODM manufacturer India, modem OEM India, UPS OEM ODM services, OEM router manufacturers in Delhi, ODM for security devices India, networking product customization India, original equipment manufacturer for internet devices, customized surveillance systems India' }}">
    <meta name="author" content="Awaiken">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#4302b2">
    <!--website-favicon-->
    {{-- <link href="{{ asset('newTemp/images/favicon.png') }}" rel="icon"> --}}
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/t_and_a.ico') }}">

    <!--plugin-css-->
    <link href="{{ asset('newTemp/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('newTemp/css/plugin.min.css') }}" rel="stylesheet">
    <link href="{{ asset('newTemp/css/all.min.css') }}" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&amp;family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">
    <!-- template-style-->
    <link href="{{ asset('newTemp/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('newTemp/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('newTemp/css/darkmode.css') }}" rel="stylesheet">
</head>

<body>
    <!--Start Preloader -->
    @extends('newTemp.layout.loder')
    <!--End Preloader -->

    <!--Start header -->
    @extends('newTemp.layout.header')
    <!--End header -->
    
    @yield('content')

    <!--Start Footer-->
    @extends('newTemp.layout.footer')
    <!--End Footer-->

    <!-- js placed at the end of the document so the pages load faster -->
    <script src="{{ asset('newTemp/js/vendor/modernizr-3.5.0.min.js') }}"></script>
    <script src="{{ asset('newTemp/js/jquery.min.js') }}"></script>
    <script src="{{ asset('newTemp/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('newTemp/js/plugin.min.js') }}"></script>
    <script src="{{ asset('newTemp/js/preloader.js') }}"></script>
    <script src="{{ asset('newTemp/js/dark-mode.js') }}"></script>
    <!--common script file-->
    <script src="{{ asset('newTemp/js/main.js') }}"></script>
    


</body>

<!-- Mirrored from separateweb.com/niwax--template/app-development.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 05 Dec 2025 08:25:21 GMT -->

</html>
