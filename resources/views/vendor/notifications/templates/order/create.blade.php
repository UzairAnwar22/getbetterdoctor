@extends('vendor.notifications.default')

@section('body')
    Dear {{ $name ?? '[name]' }},

    <br><br>
    <!-- Thank you for your order! -->
    We wanted to check in and make sure you've received your recent prescription from your Telehealth 
    visit. Please let us know if you have any questions or concerns about your prescription.
    <br><br>
    If you're satisfied with your order, please feel free to disregard this email. However, if you encounter 
    any issues or have any feedback, please don't hesitate to contact our customer support team at
    <a href="mailto:support@getbetterdoctor.com" style="text-decoration: underline; color: #000;">
    support@getbetterdoctor.com
    </a>
    <br><br>
    We value your feedback and are committed to providing you with the best possible service. Thank you 
    for choosing Better Doctor for your healthcare needs.


   

    <br><br>
@endsection
