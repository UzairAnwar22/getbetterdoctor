<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <!-- Layout config Js -->
    <script src="{{ URL::asset('build/js/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ URL::asset('build/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <script src="{{ URL::asset('libs/moment/moment-js.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jquery-validation/additional-methods.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/axios/axios.min.js') }}"></script>
    <link href="{{ URL::asset('build/libs/flowbite/flowbite.min.css') }}" type="text/css" rel="stylesheet"/>
    <link href="{{ URL::asset('build/libs/jquery-confirm/jquery-confirm.min.css') }}" type="text/css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="{{ URL::asset('build/libs/jquery-confirm/jquery-confirm.min.js') }}"></script>
    <!-- Icons Css -->
    <link href="{{ URL::asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ URL::asset('build/css/app.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    @if(env('APP_ENV')=='local')
        @vite('resources/scss/custom.scss')
        @vite('resources/scss/web.scss')
    @else
    <link href="{{ URL::asset('build/css/custom.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/css/web.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('css')
    <script src="{{ URL::asset('build/js/app-script.js') }}?v={{ time() }}"></script>
    <link rel="shortcut icon" href="{{ URL::asset('images/getbetterdoctor.ico') }}" type="image/x-icon">
    <script src="https://js.stripe.com/v3/" nonce="<?= base64_encode(random_bytes(16)) ?>"></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4QGZX2TCMB"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-4QGZX2TCMB');
    </script>

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-QPWFQVS72Z"></script> 
    <script> 
        window.dataLayer = window.dataLayer || []; 
        
        function gtag(){
            dataLayer.push(arguments);
        } 
        
        gtag('js', new Date()); 
        
        gtag('config', 'G-QPWFQVS72Z'); 
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-16951200598"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'AW-16951200598');
    </script>
    <script src="https://analytics.ahrefs.com/analytics.js" data-key="0huQgqDe7ulUStj0JYQJjw" async></script>
</head>
