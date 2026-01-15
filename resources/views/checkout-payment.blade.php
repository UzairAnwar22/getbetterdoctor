@extends('layouts.master-without-nav')
@section('title', $product['name'] . ' - Checkout')
@section('css')
    <!-- Add any CSS specific to this page -->
@endsection

@section('content')

    <div class="container mt-5">
        <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt=""
            style="width: 150px; object-fit: contain;display:block;margin:auto">
    </div>

    <section class="container p-5 d-flex gap-3">
        <div class="card w-full">
            <div class="card-header">
                <h5 class="card-title">Checkout</h5>
                @if (session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
            </div>
            <div class="card-body">
                <form action="" method="POST" id="payment-form">
                    @csrf
                    <input type="hidden" name="uid" value="{{ request()->input('uid') }}">
                    <input type="hidden" name="patient_id" value="{{ request()->input('patient_id') }}">
                    <input type="hidden" name="ques_id" value="{{ request()->input('ques_id') }}">
                    <input type="hidden" name="pid" value="{{ $product['id'] }}">
                    <input type="hidden" name="qty" value="{{ request()->input('qty', 1) }}">
                    <input type="hidden" name="currency" value="{{ $product['pricing']['currency'] }}">
                    <input type="hidden" name="price" value="{{ $product['pricing']['amount']}}">
                    <input type="hidden" name="amount" value="{{ $product['pricing']['amount'] * request()->input('qty', 1) }}">
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label for="dosage" class="form-label">Dosage</label>
                                <select name="dosage" id="dosage" class="form-select-field">
                                    <option value="Mg">Mg</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label for="shipping_occurrence" class="form-label">Shipping Occurrence</label>
                                <select name="shipping_occurrence" id="shipping_occurrence" class="form-select-field">
                                    <option value="One Time">One Time</option>
                                    <option value="Monthly">Monthly</option>
                                    <option value="Every Three Months">Every Three Months</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label" for="CardHolderName">Card Holder Name</label>
                                <input type="text" name="CardHolderName"
                                    id="CardHolderName" class="form-field" placeholder="Card Holder Name">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label" for="cardNo">Card Number</label>
                                <input type="text" id="cardNo" class="form-field"
                                    placeholder="xxxx xxxx xxxx xxxx">
                                <input type="hidden" name="CardNumber">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="cardExpiry">Expiration Date</label>
                                <input type="text" value="{{ old('cardExpiry') }}" name="cardExpiry" id="cardExpiry"
                                    class="form-field" placeholder="MM/YY">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="CVC">Security Code</label>
                                <input type="password" name="CVC" id="CVC"
                                    class="form-field" placeholder="***">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label" for="address1">Street Address</label>
                                <input type="text" name="address1" id="address1" class="form-field"
                                    placeholder="Street Address" value="{{$user->address1}}">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="City">City</label>
                                <input type="text" name="City" id="City" class="form-field"
                                    placeholder="City" value="{{$user->city}}">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="state">State/Province</label>
                                <input type="text" name="state" id="state" class="form-field"
                                    placeholder="State" value="{{$user->state}}">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="zipcode">Zip/Postal Code</label>
                                <input type="text" name="zipcode" id="zipcode" class="form-field"
                                    placeholder="Zip/Postal Code" value="{{$user->zip}}">
                                <small class="text-muted d-block">
                                    US zip code - 5 or 9 digit format OR CA zip code - 6 alphanumeric characters
                                </small>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="country">Country</label>
                                <input type="text" name="country" id="country" class="form-field"
                                    placeholder="Country" value="{{$user->country}}">
                                <small class="text-muted d-block">
                                    Please use a 2-letter country code (e.g., US, EG, GB). You can find the full list of
                                    country codes
                                    <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements"
                                        target="_blank">here</a>.
                                </small>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary d-block m-auto">
                                Pay
                                {{ $product['pricing']['currency_prefix'] }}
                                <span class="amount">
                                    {{ number_format($product['pricing']['amount'] * request()->input('qty', 1), 2) }}
                                </span>
                                ({{ $product['pricing']['currency'] }})
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card w-full" style="max-width:28rem;">
            <div class="card-header">
                <div class="card-title">{{ $product['id'] }} : {{ $product['name'] }}</div>
            </div>
            <div class="card-body">

                <ul class="list-group">
                    <li class="list-group-item d-flex justify-between border-0">
                        <span>Name</span>
                        <span class="text-end">{{ $user->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-between border-0">
                        <span>Email</span>
                        <span class="text-end">{{ $user->email }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-between border-0">
                        <span>Product ID</span>
                        <span class="text-end">{{ $product['id'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-between border-0">
                        <span>Product Name</span>
                        <span class="text-end">{{ $product['name'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-between border-0">
                        <span>Qty</span>
                        <span class="d-flex align-center w-50 justify-end">
                            <button type="button" class="btn btn-primary" style="border-radius:0;padding:5px 20px" onclick="decreaseQty(this)">-</button>
                            <div class="text-center px-4 py-2 bg-secondary qty">{{ request()->input('qty', 1) }}</div>
                            <button type="button" class="btn btn-primary" style="border-radius:0;padding:5px 20px" onclick="increaseQty(this)">+</button>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-between border-0">
                        <span>Price</span>
                        <span
                            class="text-end">{{ $product['pricing']['currency_prefix'] }}{{ number_format($product['pricing']['amount'], 2) }}
                            ({{ $product['pricing']['currency'] }})/{{ $product['pricing']['unit'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-between border-0">
                        <span>Amount</span>
                        <span
                            class="text-end">
                            {{ $product['pricing']['currency_prefix'] }}
                            <span class="amount">
                                {{ number_format($product['pricing']['amount'] * request()->input('qty', 1), 2) }}
                            </span>
                            ({{ $product['pricing']['currency'] }})
                        </span>
                    </li>
                </ul>

            </div>
        </div>
    </section>
@endsection

@section('script')
    <script src="{{ URL::asset('build/libs/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/inputmask/jquery.inputmask.js') }}"></script>
    <script>
        $(function() {

            $('#payment-form').validate({
                rules: {
                    address1: {
                        required: true
                    },
                    city: {
                        required: true
                    },
                    state: {
                        required: true
                    },
                    zipcode: {
                        required: true,
                        zipCodeFormat: true // Custom method for zip code format validation
                    },
                    country: {
                        required: true,
                        countryCodeFormat: true // Custom method for country code format validation
                    },
                    CardHolderName: {
                        required: true
                    },
                    cardNo: {
                        required: true,
                    },
                    cardExpiry: {
                        required: true,
                        validExpiryDate: true
                    },
                    CVC: {
                        required: true
                    }
                },
                messages: {
                    address1: {
                        required: 'Address is required'
                    },
                    city: {
                        required: 'City is required'
                    },
                    state: {
                        required: 'State is required'
                    },
                    zipcode: {
                        required: 'Zip/Postal Code is required',
                        zipCodeFormat: "Invalid zip/postal code format."
                    },
                    country: {
                        required: 'Country is required',
                        countryCodeFormat: "Invalid country code format. Use 2-letter codes like 'US', 'EG', 'GB'."
                    },
                    CardHolderName: {
                        required: 'Card holder name is required'
                    },
                    cardNo: {
                        required: 'Card number is required'
                    },
                    cardExpiry: {
                        required: 'Card expiry date is required',
                        validExpiryDate: 'Card expiry date is invalid'
                    },
                    CVC: {
                        required: 'CVC is required'
                    },
                    'first_name': {
                        required: 'First Name field is required',
                    },
                    'last_name': {
                        required: 'Last Name field is required',
                    },
                    'email': {
                        required: 'Email Address field is required',
                    },
                    'date_of_birth': {
                        required: 'Date of Birth field is required',
                    },
                    'phone_number': {
                        required: 'Phone Number field is required',
                    },
                    'gender': {
                        required: 'Gender field is required',
                    },
                }
            });

            $.validator.addMethod("validExpiryDate", function(value, element) {
                const parts = value.split('/');
                if (parts.length === 2) {
                    const month = parseInt(parts[0], 10);
                    const year = parseInt(parts[1], 10);
                    const currentYear = Number(new Date().getFullYear().toString().slice(-2));
                    return !(month > 12 || year < currentYear);
                }
                return false; // Invalid format
            }, "Invalid expiration date");

            $.validator.addMethod("zipCodeFormat", function(value, element) {
                // Regex pattern to match US (12345 or 12345-6789) and CA (A1A 1A1) zip/postal codes
                const usOrCaZipRegex = /^\d{5}(-\d{4})?$|^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/;
                return this.optional(element) || usOrCaZipRegex.test(value.trim());
            }, "Please enter a valid zip/postal code format.");

            // Custom method for country code format validation
            $.validator.addMethod("countryCodeFormat", function(value, element) {
                // Regex pattern for 2-letter country code (ISO 3166-1 alpha-2)
                const countryCodeRegex = /^[A-Z]{2}$/;
                return this.optional(element) || countryCodeRegex.test(value.trim());
            }, "Please enter a valid 2-letter country code.");

        });

        function collectFormData($form) {
            var formData = {};
            formData['address'] = {};
            formData['cardDetail'] = {};

            $form.serializeArray().forEach(function(item) {
                if (!$form.find(`[name="${item.name}"]`).prop('disabled')) {
                    const name = item.name.toLowerCase();
                    const addressFields = ['country', 'state', 'zipcode', 'city', 'address1', 'address2'];
                    const cardFields = ['cardexpiry', 'cardholdername', 'cardnumber', 'cvc'];

                    // Check if the name matches any address field
                    if (addressFields.some(field => name.includes(field))) {
                        // Extract the key name for address and add to address object
                        const fieldKey = addressFields.find(field => name.includes(field));
                        formData['address'][fieldKey] = item.value;
                    } else if (cardFields.some(field => name.includes(field))) {
                        // Extract the key name for address and add to address object
                        const fieldKey = cardFields.find(field => name.includes(field));
                        formData['cardDetail'][fieldKey] = item.value;
                    } else {
                        // Add to the main formData object
                        formData[name] = item.value;
                    }
                }
            });

            return formData;
        }

        $('#payment-form').on('submit', function(e) {
            e.preventDefault();

            var $form = $(this);
            var $btn = $form.find('[type="submit"]');
            var $btnHtml = $btn.html();

            if ($form.valid()) {
                $btn.html(`<i class="ri-refresh-line icon-spin me-2"></i>Please wait...`).prop('disabled', true);

                // Serialize form data to JSON
                var formData = collectFormData($form)

                // AJAX request with JSON data
                $.ajax({
                    type: 'POST',
                    url: '{{ route('checkout.payment.pay') }}',
                    contentType: 'application/json',
                    data: JSON.stringify(formData),
                    success: function(response) {
                        // Handle success response
                        toast.show('success', response.message);
                        if (response.status) {
                            const data = response.results.json;
                            window.location.href = data.redirectUrl;
                        }
                        // Optionally redirect or update UI
                    },
                    error: function(xhr, status, error) {
                        // Handle errors
                        console.error('Payment error:', error);
                        toast.show('error', xhr.responseJSON?.message)
                        // Optionally display error message
                        $btn.html($btnHtml).prop('disabled', false);
                    },
                    complete: function() {
                        // Reset button state
                        $btn.html($btnHtml).prop('disabled', false);
                    }
                });
            }
        });


        function maskCreditCard(input) {
            // Remove all spaces from the input
            input = input.replace(/\s+/g, '');

            // Allow only digits
            input = input.replace(/\D/g, '');

            // Allow only 16 digits
            if (input.length > 16) {
                input = input.substring(0, 16);
            }

            // Mask the middle digits
            var maskedNumber = input.slice(0, 2) + '********' + input.slice(-4);

            // Add spaces every 4 digits for readability
            var formattedNumber = maskedNumber.replace(/(.{4})/g, '$1').trim();

            return formattedNumber;
        }

        $('#cardNo').on('input', function() {
            var input = $(this).val();
            // Remove all spaces from the input
            input = input.replace(/\s+/g, '');

            // Allow only digits
            input = input.replace(/\D/g, '');

            // Allow only 16 digits
            if (input.length > 16) {
                input = input.substring(0, 16);
            }

            // Add spaces every 4 digits for readability
            var formattedNumber = input.replace(/(.{4})/g, '$1 ').trim();
            $(this).val(formattedNumber);
            $('[name="CardNumber"]').val(formattedNumber.replace(/\s+/, ''))
        }).on('change', function() {
            const cardNo = $(this).val().replace(/\s+/g, '');
            $('#cardNo').val(maskCreditCard(cardNo))
            $('[name="CardNumber"]').val(cardNo.replace(/\s+/, ''))
        });

        $('#cardExpiry').inputmask('99/99', {
            placeholder: 'MM/YY',
            showMaskOnHover: false,
        });

        $('#CVC').inputmask('9999', {
            placeholder: '',
            showMaskOnHover: false,
        });

        function maskPhoneNumber(phoneNumber) {
            // Remove all non-digit characters from the phone number
            var cleanNumber = phoneNumber.replace(/\D/g, '');

            if (cleanNumber.length === 0) return '';

            // Check if the phone number is empty or less than 10 digits
            if (cleanNumber.length > 0 || cleanNumber.length < 10) {
                // Extract the area code, prefix, and line number
                var areaCode = cleanNumber.substring(0, 3);
                var prefix = cleanNumber.substring(3, 6);
                var lineNumber = cleanNumber.substring(6, 10);

                // Return the masked phone number
                return `(${areaCode}) ${prefix}-${lineNumber}`
            }
        }

        $('#phone_number').on('input', function() {
            var formattedPhoneNumber = maskPhoneNumber($(this).val());
            $(this).val(formattedPhoneNumber);
        });

        function validateZipCode(zipCode) {
            // Regex pattern to match US (12345 or 12345-6789) and CA (A1A 1A1) zip/postal codes
            const usOrCaZipRegex = /^\d{5}(-\d{4})?$|^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/;

            // Remove leading and trailing whitespace from zipCode
            zipCode = zipCode.trim();

            // Test the zipCode against the regex pattern
            return usOrCaZipRegex.test(zipCode);
        }

        $('#ZipCode').on('input', function() {
            console.log(validateZipCode(this.value))
        })

        function decreaseQty(obj) {
            let originalPrice = parseFloat($('[name="price"]').val());
            let qty = parseInt($('[name="qty"]').val());
            let newQty = --qty;
            if (newQty < 1) {
                newQty = 1;
            }
            $('[name="qty"]').val(newQty);
            $('.qty').text(newQty);

            let newAmount = parseFloat(originalPrice * newQty).toFixed(2);
            $('[name="amount"]').val(newAmount);
            $('.amount').text(newAmount)
        }

        function increaseQty(obj) {
            let originalPrice = parseFloat($('[name="price"]').val());
            let qty = parseInt($('[name="qty"]').val());
            let newQty = ++qty;
            console.log(newQty);
            $('[name="qty"]').val(newQty);
            $('.qty').text(newQty);

            let newAmount = parseFloat(originalPrice * newQty).toFixed(2);
            $('[name="amount"]').val(newAmount);
            $('.amount').text(newAmount)

        }


    </script>
    <style>
        .error {
            color: var(--vz-danger);
            margin-top: 4px
        }

    </style>
@endsection
