@extends('vendor.notifications.layouts.master')

@section('content')
  <p>Welcome to Better Doctor. We are so glad that you chose Better Doctor to start the journey of taking control of your well being. Better Doctor makes it our priority to put the patient first and provide cutting edge technology and customized treatments.</p>
  <p>Your User Name is: {{ $name }}</p>
  <p>Please log on the Patient Portal to monitor any communication from our medical team or to change your password.</p>
  <p><a href="{{ route('patient.login') }}">{{ route('patient.login') }}</a></p>
  <h3><span style="color: #2c8ece;">Better Doctor’s</span> mission is to empower individuals to take control of their health and well-being by providing accessible, affordable, and convenient doctor-approved care. We believe that everyone deserves to feel their best, and we're committed to making that a reality.</h3>
@endsection