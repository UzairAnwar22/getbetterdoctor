<!DOCTYPE html>
<html lang="en">
@include('web.layout.head')
<body class="bg-gray-100">
    <main>
        @include('web.layout.header')
        @yield('content')
        @include('web.layout.footer')
        @include('web.layout.script')
    </main>
</body>
</html>
