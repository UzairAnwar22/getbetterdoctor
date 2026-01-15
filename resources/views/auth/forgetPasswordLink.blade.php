@extends('web.layout.master')
@section('title', 'Forget Password')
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
                    <h2 class="heading-37">Reset Password</h2>
                    <div class="text-block-39">Welcome back. Please enter your details.</div>
                </div>
                @if (Session::has('message'))
                         <div class="alert alert-success" role="alert">
                            {{ Session::get('message') }}
                        </div>
                @endif
                 <form action="{{ route('reset.password.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div>
                        <label for="email_address" class="field-label">Email</label>
                        <input maxlength="256" placeholder="" name="email" id="email_address"
                            class="user-email-field w-input" type="email" autocomplete="username" required=""
                            data-wf-user-form-input-type="email" autofocus value="{{ @$user_info->email}}">
                            @if ($errors->has('email'))
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            @endif
                    </div>

                    <div>
                        <label for="password" class="field-label">Password</label>
                        <input maxlength="256" placeholder="" name="password" id="password"
                            class="user-email-field w-input" type="password"  required=""
                            data-wf-user-form-input-type="password" >
                            @if ($errors->has('password'))
                                <span class="text-danger">{{ $errors->first('password') }}</span>
                            @endif
                    </div>


                    <div>
                        <label for="password-confirm" class="field-label">Confirm Password</label>
                        <input maxlength="256" placeholder="" name="password_confirmation" id="password-confirm"
                            class="user-email-field w-input" type="password" autocomplete="username" required=""
                            data-wf-user-form-input-type="password_confirmation">
                        @if ($errors->has('password_confirmation'))
                            <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                        @endif
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-full p-2 flex items-center justify-center">
                        <span id="btnText" class="font-semibold">Reset Password</span>
                    </button>
                </form>                 
            </div>
        </div><img src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/6616b1f297f02e20ccc04955_Vector.svg"
            loading="lazy" alt="" class="image-41">
    </section>
@endsection
