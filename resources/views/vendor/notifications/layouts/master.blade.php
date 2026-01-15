<!DOCTYPE html>
  <html>
  @include('vendor.notifications.layouts.header') 
  <body>
    <div class="container">
      <div class="logo">
        <img src="{{ URL::asset('images/web/gbd_Logo.png') }}" alt="Better Doctor Logo">
      </div>
      <h2 style="color: #333; text-align: left;"><span style="color: #2c8ece;">Better Doctor</span>: Your Gateway to Personalized, Doctor-Approved Care</h2>
      <p>Dear <strong>{{ $name }}</strong>,</p>
      @yield('content')
      @include('vendor.notifications.layouts.footer')
    </div>
  </body>
</html>