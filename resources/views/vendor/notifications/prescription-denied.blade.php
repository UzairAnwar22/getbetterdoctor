@extends('vendor.notifications.layouts.master')

@section('content')
  <p>We are sorry to notify you that your prescription has been denied, please login to the patient portal for further details:</p>
  <p><a href="{{ route('patient.login') }}">{{ route('patient.login') }}</a></p>
  <p>We hope that you will come back to us for any additional healthcare needs.</p>
  <p>Thank you for choosing Better Doctor.</p>
@endsection