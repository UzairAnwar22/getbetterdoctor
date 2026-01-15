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
                    <h2 class="heading-37">Forget Password</h2>
                    <div class="text-block-39">Welcome back. Please enter your details.</div>
                </div>
                @if (Session::has('message'))
                         <div class="alert alert-success" role="alert">
                            {{ Session::get('message') }}
                        </div>
                @endif
                 <form action="{{ route('forget.password.post') }}" method="POST">
                    @csrf
                    <div>
                        <label for="email_address" class="field-label">Email</label>
                        <input maxlength="256" placeholder="" name="email" id="email_address"
                            class="user-email-field w-input" type="email" autocomplete="username" required=""
                            data-wf-user-form-input-type="email" autofocus>
                                  @if ($errors->has('email'))
                                      <span class="text-danger">{{ $errors->first('email') }}</span>
                                  @endif
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-full p-2 flex items-center justify-center">
                        <span id="btnText" class="font-semibold">Send Password Reset Link</span>
                    </button>
                </form>
                 <div class="form-group row">
                    <div class="col-md-6 offset-md-4">
                        <div class="checkbox">
                            <label>
                                <a href="{{ route('patient.login') }}">Back to Login</a>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div><img src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/6616b1f297f02e20ccc04955_Vector.svg"
            loading="lazy" alt="" class="image-41">
    </section>
@endsection