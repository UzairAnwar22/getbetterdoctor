@extends('vendor.notifications.layouts.master')

@section('content')
  <p>Unfortunately your payment has been declined. Please log back into your account to provide a new payment method so we can process your prescription. You will need to select your pending order and click on the link to pay.</p>
  <p><a href="{{ route('patient.login') }}">{{ route('patient.login') }}</a></p>
  <p>Please contact us at <a href="mailto:{{ env('MAIL_SUPPORT') }}">{{ env('MAIL_SUPPORT') }}</a> with any questions or issues.</p>
  <p>Thank you for choosing Better Doctor for your healthcare needs.</p>
@endsection