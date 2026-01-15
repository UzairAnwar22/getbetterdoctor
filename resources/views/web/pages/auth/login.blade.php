@extends('web.layout.master')
@section('title', 'Login')
@section('css')
@endsection
@section('content')

    <section class="form-section">
        <div class="w-users-userformpagewrap page-wrapper">
            <div class="w-users-userloginformwrapper log-in-form-block p-3">
                <div class="div-block-110">
                    <div class="div-block-111"><img
                            src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/6616ac4a97020bd4f564cbe8_Logo.svg"
                            loading="lazy" alt=""></div>
                    <h2 class="heading-37">Welcome back</h2>
                    <div class="text-block-39">Welcome back. Please enter your details.</div>
                </div>
                 
                <form action="javascript:void(0)" method="post" id="loginForm" autocomplete="off">
                    <div>
                        <label for="Email" class="field-label">Email</label>
                        <input maxlength="256" placeholder="" name="email" id="email"
                            class="user-email-field w-input" type="email" autocomplete="username" required=""
                            data-wf-user-form-input-type="email">
                    </div>
                    <div>
                        <label for="Password" class="field-label">Password</label>
                        <input maxlength="256" placeholder="" name="password" id="password"
                            class="user-password-field w-input" type="password" required=""
                            data-wf-user-form-input-type="password">
                    </div>
                    <button type="submit" class="btn btn-primary w-full p-2 flex items-center justify-center">
                        <div role="status" class="hidden" id="spinner">
                            <svg aria-hidden="true" class="w-5 h-5 mx-2 animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#ffffff"/>
                                <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="#6d28d9"/>
                            </svg>
                            <span class="sr-only">Loading...</span>
                        </div>
                        <span id="btnText" class="font-semibold">Sign In</span>
                    </button>
                </form>
                 <div class="form-group row">
                    <div class="col-md-6 offset-md-4">
                        <div class="checkbox">
                            <label>
                                <a href="{{ route('forget.password.get') }}">Forgot Your Password? Reset Password</a>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div><img src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/6616b1f297f02e20ccc04955_Vector.svg"
            loading="lazy" alt="" class="image-41">
    </section>


@endsection
@section('script')
<script>

    $(function(){


        $('#loginForm').validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true
                },
            },
            messages: {
                email: {
                    required: 'Please enter your email address.',
                    email: 'Please enter a valid email address.'
                },
                password: {
                    required: 'Please enter your password.'
                },
            },
        });

        $('#loginForm').on('submit', function(e){
            e.preventDefault();
    
            let $form = $(this);
            let $btn = $form.find('#loginBtn');
            let $btnText = $form.find('#btnText');
            let $spinner = $form.find('#spinner');

            if($form.valid()){
                $btn.prop('disabled', true); // Disable the button
                $btnText.text('Please wait...'); // Change button text
                $spinner.removeClass('hidden'); // Show the spinner

                let formData = new FormData(this);

                axios.post('{{ route('login') }}', formData)
                    .then(response => {
                        const { message, results } = response.data;
                        if(response.data.success){

                            const user = results?.json?.user;
                            const accessToken = user?.accessToken?.accessToken;
                            const redirectUrl = results?.json?.redirectUrl;
                             // Redirect to the home page or any desired route
                            if(redirectUrl){
                                    toast.show('success', message);
                                    window.location.href  = redirectUrl;
                            }


                            if (accessToken) {
                                localStorage.setItem('accessToken', accessToken);
                                localStorage.setItem('user', JSON.stringify(user));
                                console.log('Access token and user data stored in local storage.');

                                // Optionally show a success message
                                toast.show('success', message);
                                window.location.href = '{{ route("web.index") }}';


                            }
                        } else {
                            toast.show('error', message);
                            $btn.prop('disabled', false); // enable the button
                            $btnText.text('Sign In'); // change button text
                            $spinner.addClass('hidden'); // hide the spinner
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        let errorMessage = error.response.data.message || 'Login failed. Please try again.';
                        toast.show('error', errorMessage);
                        $btn.prop('disabled', false); // Disable the button
                        $btnText.text('Sign In'); // Hide the button text
                        $spinner.addClass('hidden'); // Show the spinner
                    })
            }
        });


    })

</script>
@endsection
