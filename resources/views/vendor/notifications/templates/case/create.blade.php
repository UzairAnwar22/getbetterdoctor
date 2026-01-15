@extends('vendor.notifications.default')

@section('body')
    Dear {{ $name }},
    <br>
    <br>

    Your medical provider has sent you a note related to your case. To view this
    note please login to the patient portal below.

    <br>
    <br>

    <a href="{{ route('patient.login') }}" style="color:black">
         https://getbetterdoctor.com/patient/auth/login
    </a>

    <br>
    <br>


    Thank you for choosing Better Doctor for your healthcare needs.

    <br>
    <br>

@endsection
