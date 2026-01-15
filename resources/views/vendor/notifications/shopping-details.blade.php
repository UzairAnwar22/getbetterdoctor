@extends('vendor.notifications.layouts.master')

@section('content')
  <p>We are pleased to notify you that your prescription has been shipped by the pharmacy. In order to track your shipment please click on the tracking number below</p>
  <p style="text-decoration: underline;">{{ $trackingNumber }}</p>
  <p>Thank you for choosing Better Doctor.</p>
@endsection