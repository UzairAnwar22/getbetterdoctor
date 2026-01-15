@extends('vendor.notifications.default')

@section('body')
Dear {{ $name }},
<br>
<br>
Welcome to {{ config('app.name') }}. We are so glad that you chose Better Doctor to start the journey of taking control of your well being.  Better Doctor makes it our 
priority to put the patient  ﬁ rst and provide cutting edge technology and 
customized treatments.  
<br>
<br>
Your User Name is : {{ $email }}
<br>
<br>
Please log on the Patient Portal to monitor any communication from our 
medical team or to change your password.
<br>
<br>
<a href="{{ route('patient.login') }}" style="color:black">
   https://getbetterdoctor.com/patient/auth/login
</a>
<br>
<br>

<strong style="color: #2c8ece;">Better Doctor’s</strong>&nbsp;mission is to empower individuals to take control of their health and well-being by providing 
accessible, a ﬀ ordable, and convenient doctor-approved 
care. We believe that everyone deserves to feel their best, and we're committed to making that a reality.
<br>
<br>



@if(isset($actionUrl) && !empty($actionUrl))
Please use the link below for a one-time login to your account:
<br>
<br>
<a href="{{$actionUrl}}" style="
    background-color: #2c8ece;
    border-radius: 50px;
    width: auto;
    min-width: 160px;
    height: 48px;
    padding: 14px 32px;
    text-decoration: none;
    color: #ffffff;
    text-align: center;
    width: 100%;
    font-family: Satoshi, sans-serif;
    font-size: 18px;
    font-weight: 700;
    text-decoration: none;">
    @if(isset($actionText) && !empty($actionText))
    {{$actionText}}
    @else
    Click Here
    @endif
</a>
@endif



@endsection
