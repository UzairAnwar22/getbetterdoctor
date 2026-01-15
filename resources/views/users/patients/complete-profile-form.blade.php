@extends('layouts.master-without-nav')
@section('title', $pageAttributes['title'])
@section('css')
    <!-- Add any CSS specific to this page -->
@endsection

@section('content')

    <section class="container p-5 d-flex gap-3">
        <div class="card w-1/2 mx-auto">
            <div class="card-header">
                <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt="" style="width: 150px; object-fit: contain;display:block;margin:auto">
            </div>
            <div class="card-body">
                @if (session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <form action="" method="POST" id="patient-form">
                    @csrf
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="first_name">First Name</label>
                                <input type="text" value="{{ old('first_name') }}" name="first_name" id="first_name"
                                    class="form-field" placeholder="First Name">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="last_name">Last Name</label>
                                <input type="text" value="{{ old('last_name') }}" name="last_name" id="last_name"
                                    class="form-field" placeholder="Last Name">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" value="" name="password" id="password"
                                    class="form-field" placeholder="Password">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="dob">Date of Birth</label>
                                <input type="text" name="dob"
                                    id="dob" class="form-field bg-white" data-provider="flatpickr"
                                    data-maxDate="{{ date('d-m-Y', strtotime('-12 months')) }}" data-date-format="d-m-Y" placeholder="d-m-Y" onchange="checkAgeTrashold(this)">
                            </div>
                        </div>
                    </div>
                    <div class="row" id="weightHeightContainer" style="display: none">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="weight">Weight</label>
                                <input type="text" value="" name="weight" id="weight"
                                    class="form-field" placeholder="0-300" disabled>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="height">Height</label>
                                <input type="text" value="" name="height" id="height"
                                    class="form-field" placeholder="0-300" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="phone_number">Phone Number</label>
                                <input type="hidden" name="phone_type" value="2">
                                <input type="text" name="phone_number"
                                    id="phone_number" class="form-field" placeholder="Phone Number">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="gender">Gender</label>
                                <select name="gender" id="gender" class="form-select-field">
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label" for="address">Street Address</label>
                                <input type="text" name="address1" id="address" class="form-field"
                                    placeholder="Street address">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="city">City</label>
                                <input type="text" name="city" id="city" class="form-field" placeholder="City">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="state">State/Province</label>
                                <input type="text" name="state" id="state" class="form-field"
                                    placeholder="State">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="zipcode">Zip/Postal Code</label>
                                <input type="text" name="zipcode" id="zipcode" class="form-field"
                                    placeholder="Zip/Postal Code">
                                <small class="text-muted d-block">
                                    US zip code - 5 or 9 digit format OR CA zip code - 6 alphanumeric characters
                                </small>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="country">Country</label>
                                <input type="text" name="country" id="country" class="form-field"
                                    placeholder="Country">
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
                               Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script src="{{ URL::asset('build/libs/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/inputmask/jquery.inputmask.js') }}"></script>
    <script>
        $(function() {

            $('#patient-form').validate({
                rules: {
                    address: {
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
                    first_name: {
                        required: true,
                        maxlength: 50 // Assuming a maximum length for first name
                    },
                    last_name: {
                        required: true,
                        maxlength: 50 // Assuming a maximum length for last name
                    },
                    password: {
                        required: true,
                        min: 8
                    },
                    dob: {
                        required: true,
                    },
                    phone_number: {
                        required: true,
                    },
                    gender: {
                        required: true,
                        range: [0, 1, 2, 9] // Assuming ISO 5218 values
                    }
                },
                messages: {
                    address: {
                        required: 'address is required'
                    },
                    city: {
                        required: 'City is required'
                    },
                    state: {
                        required: 'State is required'
                    },
                    zipcode: {
                        required: 'Zip/Postal Code is required',
                        zipCodeFormat: 'Invalid zip/postal code format.'
                    },
                    country: {
                        required: 'Country is required',
                        countryCodeFormat: 'Invalid country code format. Use 2-letter codes like "US", "EG", "GB".'
                    },
                    first_name: {
                        required: 'First Name is required',
                        maxlength: 'First Name cannot exceed 50 characters'
                    },
                    last_name: {
                        required: 'Last Name is required',
                        maxlength: 'Last Name cannot exceed 50 characters'
                    },
                    password: {
                        required: 'Password is required',
                        min: 'The password must be at least 8 characters'
                    },
                    dob: {
                        required: 'Date of Birth is required',
                    },
                    phone_number: {
                        required: 'Phone Number is required',
                    },
                    gender: {
                        required: 'Gender is required',
                        range: 'Please select a valid gender option'
                    }
                }
            });

            // Custom method for zip code format validation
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

            $form.serializeArray().forEach(function(item) {
                if (!$form.find(`[name="${item.name}"]`).prop('disabled')) {
                    const name = item.name.toLowerCase();
                    const addressFields = ['country', 'state', 'zipcode', 'city', 'address1', 'address2'];

                    // Check if the name matches any address field
                    if (addressFields.some(field => name.includes(field))) {
                        // Extract the key name for address and add to address object
                        const fieldKey = addressFields.find(field => name.includes(field));
                        formData['address'][fieldKey] = item.value;
                    } else {
                        // Add to the main formData object
                        formData[name] = item.value;
                    }
                }
            });

            return formData;
        }

        /**
         * Decodes HTML entities in a given string.
         * @param {string} encodedString - The string with HTML entities to decode.
         * @returns {string} - The decoded string.
         */
        function decodeHtmlEntities(encodedString) {
            // Create a temporary DOM element
            let textarea = document.createElement('textarea');
            // Set its innerHTML to the encoded string
            textarea.innerHTML = encodedString;
            // Return the decoded value
            return textarea.value;
        }

        $('#patient-form').on('submit', function(e) {
            e.preventDefault();

            var $form = $(this);
            var $btn = $form.find('[type="submit"]');
            var $btnHtml = $btn.html();

            if ($form.valid()) {
                $btn.html(`<i class="ri-refresh-line icon-spin me-2"></i>Please wait...`).prop('disabled', true);

                // Serialize form data to JSON
                var formData = collectFormData($form);
                formData['token'] = '{{ $token }}';

                // AJAX request with JSON data
                $.ajax({
                    type: 'POST',
                    url: '{{ route('api.patient.complete-profile', $user) }}',
                    contentType: 'application/json',
                    data: JSON.stringify(formData),
                    success: function(response) {
                        // Handle success response
                        toast.show('success', response.message);
                        if (response.status) {
                            const data = response.results.json;
                            if(data?.redirectUrl){
                                window.location.href = data.redirectUrl;
                            }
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
    </script>
    <style>
        .error {
            color: var(--vz-danger);
            margin-top: 4px
        }
    </style>
    <script>

        function checkAgeTrashold(obj) {
            const ageThreshold = 18; // Adjust as needed
            const dob = moment(obj.value, 'DD-MM-YYYY');
            const today = moment();
            const age = today.diff(dob, 'years');

            const weightHeightContainer = $('#weightHeightContainer');

            if (age <= ageThreshold) {
                weightHeightContainer.show();
                weightHeightContainer.find('input').prop('disabled', false);
            } else {
                weightHeightContainer.hide();
                weightHeightContainer.find('input').prop('disabled', true);
            }
        }

    </script>
@endsection
