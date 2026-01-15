@extends('vendor.notifications.layouts.master')

@section('content')
  <p>Your medical provider has sent you a note related to your case. To view this note please login to the patient portal below.</p>
  <p><a href="{{ route('patient.login') }}">{{ route('patient.login') }}</a></p>
  <p>Thank you for choosing Better Doctor for your healthcare needs.</p>
@endsection