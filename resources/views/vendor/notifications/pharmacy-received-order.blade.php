@extends('vendor.notifications.layouts.master')

@section('content')
  <p>We are pleased to notify you that your prescription has been received by the pharmacy and is now processing. As soon as your order has shipped we will notify you and update the patient portal with tracking information.</p>
  <p><a href="{{ route('patient.login') }}">{{ route('patient.login') }}</a></p>
  <p>Thank you for choosing Better Doctor.</p>
@endsection