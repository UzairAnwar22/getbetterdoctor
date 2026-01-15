@extends('layouts.master')
@section('title', $pageAttributes['title'])
@section('css')
@endsection
@section('content')

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="flex justify-between items-center mb-3">
        <div>
            <h4 class="text-2xl font-semibold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                {{ $pageAttributes['title'] }}</h4>
        </div>
        <div class="flex justify-end items-center gap-x-2">
            <a href="{{ route('accounts.admin') }}" class="btn btn-secondary">
                <i class="ri-arrow-left-line"></i>
                Back
            </a>
        </div>
    </div>

    <div class="w-75 mx-auto bg-white p-4 rounded-lg shadow my-5">
        <form action="javascript:void(0)" method="post" id="form">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name<sup class="text-danger">*</sup></label>
                <input type="text" class="form-field" id="name" name="name"
                    value="{{ old('name', $user->name ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email<sup class="text-danger">*</sup></label>
                <input type="text" class="form-field" id="email" name="email"
                    value="{{ old('email', $user->email ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password<sup class="text-danger">*</sup></label>
                <input type="password" class="form-field" id="password" name="password" value="">
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone<sup class="text-danger">*</sup></label>
                <input type="text" class="form-field num-only" id="phone" name="phone"
                    value="{{ old('phone', $user->phone ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="address1" class="form-label">Address</label>
                <input type="text" class="form-field" id="address1" name="address1"
                    value="{{ old('address1', $user->address1 ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-field" id="city" name="city"
                    value="{{ old('city', $user->city ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="state" class="form-label">State</label>
                <input type="text" class="form-field" id="state" name="state"
                    value="{{ old('state', $user->state ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="zip" class="form-label">Zip</label>
                <input type="text" class="form-field" id="zip" name="zip"
                    value="{{ old('zip', $user->zip ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="npi" class="form-label">NPI</label>
                <input type="text" class="form-field" id="npi" name="npi"
                    value="{{ old('npi', $user->npi ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="ssn" class="form-label">SSN</label>
                <input type="text" class="form-field" id="ssn" name="ssn"
                    value="{{ old('ssn', $user->ssn ?? '') }}">
            </div>
            <div class="flex justify-end items-center gap-x-2">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line"></i>
                    Save
                </button>
            </div>
        </form>
    </div>


@endsection
@section('script')
    <script>
        $(function() {
            $('#form').validate({
                rules: {
                    name: 'required',
                    email: {
                        required: true,
                        email: true,
                        remote: {
                            url: "{{ route('common.check-email-exists') }}",
                            type: "get",
                            data: {
                                email: function() {
                                    return $("#email").val();
                                }
                            }
                        }
                    },
                    password: 'required',
                    Phone: {
                        required: true,
                        minlength: 10
                    }
                },
                messages: {
                    name: 'Name field is required',
                    email: {
                        required: 'Eemail address field is required',
                        email: 'Please enter a valid email address',
                        remote: 'Email already already exists'
                    },
                    password: 'Password field is required',
                    phone: {
                        required: 'Phone field is required',
                        minlength: 'Please enter a valid phone'
                    }
                }
            });

            // Intercept form submission event
            $('#form').submit(function(event) {

                // Prevent default form submission
                event.preventDefault();

                const $form = $(this);
                const $btn = $form.find('[type="submit"]');
                const $btnText = $btn.find('.btn-text');
                const $spinner = $btn.find('.spinner');



                if (!$form.valid()) return;

                $btn.prop('disabled', true); // Disable the button
                $btnText.text('Please wait...'); // Change button text
                $spinner.removeClass('hidden'); // Show the spinner

                // Serialize form data to JavaScript object
                let formData = $form.serializeArray();

                // Convert form data to JSON
                let jsonData = {};
                $.each(formData, function(index, field) {
                    jsonData[field.name] = field.value;
                });

                // Make a POST request using Axios
                axios.post('{{ route('accounts.admin.store') }}', jsonData)
                    .then(function(response) {
                        // Handle success response
                        if (response.data.status) {
                            $form[0].reset(); // Reset the form
                            $('meta[name="csrf-token"]').attr('content', response.data
                                .token); // Refresh CSRF token
                            toast.show('success', response.data.message);
                            $btn.prop('disabled', false); // Enable the button
                            $btnText.text('Create Now'); // Change button text
                            $spinner.addClass('hidden'); // Hide the spinner

                        } else {
                            toast.show('error', response.data.message);
                            $btn.prop('disabled', false); // Enable the button
                            $btnText.text('Create Now'); // Change button text
                            $spinner.addClass('hidden'); // Hide the spinner
                        }
                    })
                    .catch(function(error) {
                        // Handle error response
                        console.error(error);
                        toast.show('error', error.response.data.message);
                        $btn.prop('disabled', false); // Enable the button
                        $btnText.text('Create Now'); // Change button text
                        $spinner.addClass('hidden'); // Hide the spinner
                    });
            });

        });
    </script>
@endsection
