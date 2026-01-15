@extends('vendor.notifications.default')

@section('body')

Hi {{ $name }},
<br>
<br>
For your security, we need to verify your identity. Please use the following code to complete your login:

<br>
<br>
Your code is: <b>{{ $twoFactorCode }}</b>
<br>
<br>
This code will expire in 10 minutes. If you did not request this, please ignore this email or contact our support team immediately.
<br>
<br>

@endsection
