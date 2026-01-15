@extends('layouts.master-without-nav')
@section('title', 'Signin')
@section('content')
<div class="auth-page-wrapper flex w-screen h-screen overflow-hidden">

    <div class="auth-page-cover w-2/5 h-screen d-none d-md-flex items-center justify-center">
        <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt="" style="width: 300px; object-fit: contain; ">
    </div>
    <div class="auth-page-form md:w-4/7 w-full bg-white">

    <div class="card card-body h-100 bg-none">
        <div class="w-72 m-auto">
            <h4 class="text-xl mb-2 font-semibold">
                Two-factor authentication
            </h4>
            <p class="text-xs font-light text-gray-400 mb-3">
                Enter the six-digit code sent to your email.
            </p>
            <form id="twoFactorAuthForm" class="space-y-4 md:space-y-6" action="{{route('two-factor-auth')}}" method="POST" id="two-factor-varify-form">
                @csrf <!-- Include CSRF token for form security -->
                <div>
                    <input type="text" name="email_verification_code" id="email_verification_code"
                        class="form-field"
                        placeholder="Enter the code" required>
                </div>


                <button type="submit" class="btn btn-primary w-full p-2 flex items-center justify-center">
                    <div role="status" class="hidden" id="spinner">
                        <svg aria-hidden="true" class="w-5 h-5 mx-2 animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#ffffff"/>
                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="#6d28d9"/>
                        </svg>
                        <span class="sr-only">Loading...</span>
                    </div>
                    <span id="btnText" class="font-semibold">Confirm 2FA Code</span>
                </button>
            </form>
        </div>
    </div>

    </div>

</div>
@endsection
@section('script')
<script>
    $('two-factor-varify-form').validate({
        rules: {
            email_verification_code: {
                required: true,
                minlength: 6,
                maxlength: 6
            }
        },
        messages: {
            email_verification_code: {
                required: "Please enter the code",
                minlength: "The code must be 6 characters long",
                maxlength: "The code must be 6 characters long"
            }
        }
    });

    $('#twoFactorAuthForm').on('submit', function(e) {
        e.preventDefault();

        let $form = $(this);
        let $btn = $form.find('button[type="submit"]');
        let $btnText = $btn.text();
        let $spinner = $form.find('#spinner');
        let $route = $form.attr('action');

        $btn.prop('disabled', true).text('Please wait...').append($spinner); // Disable the button and add spinner

        let formData = new FormData(this);

        axios.post($route, formData)
            .then(response => {
                const { message, success } = response.data;

                if (success) {
                    toast.show('success', message); // Show success message

                    // Optionally store access token and user data in localStorage
                    const accessToken = response.data.accessToken;
                    if (accessToken) {
                        localStorage.setItem('accessToken', accessToken);
                    }

                    // Redirect to the home page or any other desired route
                    if(response.data?.redirect_url){
                        window.location.href = response.data?.redirect_url;
                    }
                    window.location.href = '{{ route("order") }}';
                } else {
                    toast.show('error', message); // Show error message
                    $btn.prop('disabled', false).text($btnText); // Re-enable the button
                    $spinner.remove(); // Remove spinner
                }
            })
            .catch(error => {
                let errorMessage = error.response?.data?.message || 'Verification failed. Please try again.';
                toast.show('error', errorMessage);
                $btn.prop('disabled', false).text($btnText); // Re-enable the button
                $spinner.remove(); // Remove spinner
            });
    });
    </script>
@endsection
