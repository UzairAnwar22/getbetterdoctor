@extends('vendor.notifications.layouts.master')

@section('content')
  <p>Your case has been assigned to a medical provider. Please sign into the patient portal to monitor any questions they may have for you.</p>
  <p><a href="{{ route('patient.login') }}">{{ route('patient.login') }}</a></p>
  <p>If there are no questions you will be notified if your prescription has been approved or denied shortly.</p>
  <p>Thank you for choosing Better Doctor for your healthcare needs.</p>
@endsection