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
<script src="{{ URL::asset('build/libs/jquery-confirm/jquery-confirm.min.js') }}"></script>
<!-- Icons Css -->
<link href="{{ URL::asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
<!-- App Css-->
<link href="{{ URL::asset('build/css/app.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
<!-- custom Css-->
@if(env('APP_ENV')=='local')
    @vite('resources/scss/custom.scss')
@else
<link href="{{ URL::asset('build/css/custom.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
@endif
<meta name="csrf-token" content="{{ csrf_token() }}">
@yield('css')
<script src="{{ URL::asset('build/js/app-script.js') }}?v={{ time() }}"></script>

<style>
    .cke_notifications_area {
        visibility: hidden;
    }
</style>
<script src="https://analytics.ahrefs.com/analytics.js" data-key="0huQgqDe7ulUStj0JYQJjw" async></script>