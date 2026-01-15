<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PatientAuthController extends Controller
{

    /**
     * showLoginForm
     */
    public function showLoginForm(){

        return view('web.pages.auth.login');

    }

    /**
     * login
     */
    public function login(){}

    /**
     * showRegisterForm
     */
    public function showRegisterForm(){

        return view('web.pages.auth.register');

    }

    /**
     * show2FactorForm
     */
    public function show2FactorForm(){}

    /**
     * showEmailVerifyForm
     */
    public function showEmailVerifyForm(){}

    /**
     * showResetPasswordForm
     */
    public function showResetPasswordForm(){}

    /**
     * showConfirmPasswordForm
     */
    public function showConfirmPasswordForm(){}

    /**
     * logout
     */
    public function logout(){}
}
