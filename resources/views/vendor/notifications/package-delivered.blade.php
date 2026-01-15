@extends('vendor.notifications.layouts.master')

@section('content')
  <p>We are pleased to notify you that your prescription has been delivered. If you have not received the package you can track your shipment please click on the tracking number below:</p>
  <p style="text-decoration: underline;">{{ $trackingNumber }}</p>
  <p>If you did not receive the package and can’t locate it with the help of the shipping carrier please contact us at <a href="mailto:{{ env('MAIL_SUPPORT') }}">{{ env('MAIL_SUPPORT') }}</a>.</p>
  <p>Thank you for choosing Better Doctor.</p>
@endsection