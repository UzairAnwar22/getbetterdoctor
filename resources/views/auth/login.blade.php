@extends('layouts.master-without-nav')
@section('title', 'Signin')
@section('content')
<div class="auth-page-wrapper flex w-screen h-screen overflow-hidden">

    <div class="auth-page-cover w-2/5 h-screen d-none d-md-flex items-center justify-center">
        <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt="" style="width: 300px; object-fit: contain; ">
    </div>
    <div class="auth-page-form md:w-4/7 w-full bg-white">


        <nav class="text-end p-3">
            <p class="text-xs font-light text-gray-500 dark:text-gray-400">
                Not a member?
                <a href="{{ route('register') }}" class="font-medium text-violet-600 hover:underline dark:text-violet-500">
                    Sign up
                </a>
            </p>
        </nav>

        <div class="card card-body h-100 bg-none">
            <div class="w-72 m-auto">
                <h4 class="text-xl mb-2 font-semibold">
                    Welcome Back!
                </h4>
                <form class="space-y-4 md:space-y-6" action="javascript:void(0)" id="loginForm">

                    <div>
                        <label for="email" class="form-label">Your email</label>
                        <input type="email" name="email" id="email" class="form-field" placeholder="name@company.com">
                    </div>
                    <div>
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" placeholder="••••••••" class="form-field" required="">
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-start">
                            <div class="checkbox-container">
                              <input id="remember" name="remember" aria-describedby="remember" type="checkbox" class="checkbox-input">
                              <label for="remember" class="checkbox-label">Remember me</label>
                            </div>
                        </div>
                        <a href="#" class="text-sm font-medium text-primary hover:no-underline">Forgot password?</a>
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
            </div>
        </div>

    </div>

</div>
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
                                window.location.href = '{{ route("order") }}';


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
