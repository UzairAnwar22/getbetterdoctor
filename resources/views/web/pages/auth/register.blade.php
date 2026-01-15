@extends('web.layout.master')
@section('title', 'Register')
@section('css')
@endsection
@section('content')
    <section class="form-section">
        <div class="w-users-userformpagewrap page-wrapper">
            <div class="w-users-usersignupformwrapper log-in-form-block">
                <div class="div-block-110">
                    <div class="div-block-111"><img
                            src="{{ URL::asset('build/images/gbd_Logo-sm.svg') }}"
                            loading="lazy" alt=""></div>
                    <h2 class="heading-37">Sign up</h2>
                    <div class="text-block-39">Create new account</div>
                </div>
                <form method="post" data-wf-user-form-type="signup">
                    <div class="div-block-112">
                        <div class="div-block-113">
                            <label for="Name" class="field-label">Name</label>
                            <input class="user-email-field w-input" maxlength="256" name="" data-name=""
                                data-wf-user-field="wf-user-field-name" placeholder="" fieldtype="data-wf-user-field-type"
                                type="text" id="wf-sign-up-name" required="">
                        </div>
                        <div class="div-block-114">
                            <label for="last-name" class="field-label">Last name</label>
                            <input class="user-email-field w-input" maxlength="256" name="" data-name="field"
                                data-wf-user-field="a8012e13a4dd8d244d341df2af3c38b4" placeholder="" fieldtype=""
                                data-wf-user-field-type="PlainText" type="text" id="last-name">
                        </div>
                    </div>
                    <label for="Email" class="field-label">Email</label>
                    <input placeholder="" id="wf-sign-up-email" maxlength="256" name="Email"
                        class="user-email-field w-input" type="email" autocomplete="username" required=""
                        data-wf-user-form-input-type="email">
                    <label for="Password" class="field-label">Password</label>
                    <input placeholder="" id="wf-sign-up-password" data-name="" maxlength="256" name="Password"
                        class="user-password-field w-input" type="password" required=""
                        data-wf-user-form-input-type="password">

                    <div class="checkbox-container">
                        <input id="agree_tc" name="agree_tc" aria-describedby="agree_tc" type="checkbox" class="checkbox-input">
                        <label for="agree_tc" class="checkbox-label font-normal">
                            By creating an account, I agree to this website's
                            <a href="#" class="text-underline text-primary">privacy policy</a>
                            and
                            <a href="#" class="text-underline text-primary">terms of service</a>
                        </label>
                    </div>
                    <div class="checkbox-container">
                        <input id="send_promotion_email" name="send_promotion_email" aria-describedby="send_promotion_email" type="checkbox" class="checkbox-input">
                        <label for="send_promotion_email" class="checkbox-label font-normal">
                            I consent to receive marketing emails.
                        </label>
                    </div>
                    <input type="submit" class="w-users-userformbutton submit-button-2 w-button"
                        value="Sign Up" wf-submit-button-value="Sign Up">
                    <div class="w-users-userformfooter"><span class="text-span-3">Already have an account?</span><a
                            href="{{ route('patient.login') }}" class="link-block-5 w-inline-block">Log In</a></div>
                </form>
            </div>
        </div><img src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/6616b1f297f02e20ccc04955_Vector.svg"
            loading="lazy" alt="" class="image-41">
    </section>
@endsection
@section('script')
@endsection
