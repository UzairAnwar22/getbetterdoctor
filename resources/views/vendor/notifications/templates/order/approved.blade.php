@extends('vendor.notifications.default')

@section('body')
    Dear {{ $name ?? '[name]' }},
    <br><br>

    We are pleased to notify you that your prescription has been approved and we have processed your payment.
    <br>
    <br>

    It is now being sent to the pharmacy for ful ﬁllment, we will keep you updated 
    soon with shipping information.

    <br>
    <br>
    Thank you for choosing Better Doctor for your healthcare needs.

    <br><br>
@endsection
