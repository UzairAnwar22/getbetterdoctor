<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use App\Models\User;
use App\Enums\RolesEnum;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PatientResource;
use Illuminate\Support\Facades\Validator;
use App\Notifications\TwoFactorAuthenticationEmail;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {

        return view('auth.login');
    }

    public function login(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required',
                'password' => 'required'
            ], [
                'required' => 'The :attribute is required'
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 422);
            }

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return $this->error([], 'Invalid credentials. Please check your email and password and try again.', 422);
            }
            if ($user->role->key == RolesEnum::patient && $user->two_factor_status == 1) {

                $user->two_factor_code = Str::random(6);
                $user->two_factor_expiry = Carbon::now()->addMinutes(10);
                $user->save();
                $user->notify(new TwoFactorAuthenticationEmail($user));

                return $this->success(
                    [
                        'user' => $user,
                        'redirect_url' => route('two-factor-authentication')
                    ],
                    'Two-factor authentication code sent to your email address'
                );
            }

            if ($user->two_factor_status == 0) {


                $params = $request->only('email', 'password');
                if (Auth::attempt($params, $request->remember)) {
                    $user = Auth::user();
                    $accessToken = $user->createToken('authToken')->accessToken;
                    $user->accessToken = [
                        'accessToken' => $accessToken,
                        'tokenType' => 'Bearer',
                    ];

                    if ($user->role->key == RolesEnum::patient) {
                        $user->load('patient');
                    }

                    if($user->role->key == RolesEnum::patient){
                        $user = new PatientResource($user);
                    }

                    return $this->success(['user' => $user], 'Login successful');
                }
            }

            return $this->error([], 'Invalid credentials. Please check your email and password and try again.', 422);
        } catch (\Exception $e) {
            return $this->exception($e);
        }
    }

    public function createRefreshToken()
    {
        try {
            $accessToken = auth()->user()->createToken('authToken')->accessToken;
            return $this->success([
                'refresh_token' => [
                    'access_token' => $accessToken,
                    'token_type' => 'Bearer',
                ]
            ], 'Refresh token created successfully');
        } catch (\Exception $e) {
            return $this->exception($e);
        }
    }

    public function showRegisterForm()
    {

        return view('auth.register');
    }

    public function show2FactorForm()
    {
      return view('auth.2factor-authentication');
    }

    public function twoFactorAuth(Request $request)
    {
        try {
            // Validate the 2FA code
            $validator = Validator::make($request->all(), [
                'email_verification_code' => 'required',
            ], [
                'required' => 'The :attribute is required'
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 422);
            }

            // Verify the user by their 2FA code
            $user = User::where('two_factor_code', $request->email_verification_code)->first();

            if (!$user) {
                return $this->error([], 'Invalid two-factor authentication code.', 422);
            }

            // Check if the code has expired
            if ($user->two_factor_expiry < Carbon::now()) {
                return $this->error([], 'The two-factor authentication code has expired.', 422);
            }

            // Clear the two-factor code after verification
            $user->two_factor_code = null;
            $user->two_factor_expiry = null;
            $user->save();

            // Log the user in
            Auth::login($user);

            // Generate access token
            $accessToken = $user->createToken('authToken')->accessToken;
            $user->accessToken = [
                'accessToken' => $accessToken,
                'tokenType' => 'Bearer',
            ];

            return $this->success(['user' => $user, 'accessToken' => $accessToken, 'redirect_url' => route('order')], 'Two-factor authentication verified and login successful.');
        } catch (\Exception $e) {
            return $this->exception($e);
        }
    }

    public function showEmailVerifyForm()
    {

        return view('auth.verify');
    }

    public function showResetPasswordForm()
    {

        return view('auth.reset-password');
    }

    public function showConfirmPasswordForm()
    {

        return view('auth.confirm-password');
    }

    public function logout(Request $request)
    {

        $role = auth()->user()->role;

        Auth::logout();
        session()->flash('success', 'Logout successfully');
        if($role->key == RolesEnum::patient){
            return redirect()->back();
        }
        return redirect()->route('login');
    }

    public function account_exists(Request $request)
    {

        try {

            $validator = Validator::make($request->all(), [
                'email' => 'required|email'
            ], [
                'required' => 'The :attribute be required',
                'email' => 'The :attribute must be a valid email address'
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 422);
            }

            $email = $request->input('email');
            $user = User::where(DB::raw('LOWER(`email`)'), strtolower($email))
                ->where('is_completed', true)
                ->first();

            if ($user) {
                if($user->role->key == RolesEnum::patient){
                    if($user->patient){
                        $user->load('patient');
                        return $this->success([
                            'exist' => true,
                            'user' => new PatientResource($user)
                        ], 'This user already exists please choose different email address');
                    }
                } else {
                    return $this->success([
                        'exist' => true,
                        'user' => new UserResource($user)
                    ], 'This user already exists please choose different email address');
                }
            }

            return $this->success([
                'exist' => false
            ], 'There is no any account assiociate with this email address');
        } catch (\Exception $e) {
            return $this->exception($e);
        }
    }


    // patientRegister
    public function patientRegister(Request $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                // Define validation rules and custom messages
                $rules = [
                    'email' => 'required|email',
                ];

                $messages = [
                    'required' => 'The :attribute is required',
                ];

                // Validate the request data
                $validator = Validator::make($request->all(), $rules, $messages);

                if ($validator->fails()) {
                    return $this->error($validator->errors(), $validator->errors()->first(), 422);
                }

                // Check if user exists and is completed
                $user = User::where('email', $request->email)->first();

                if ($user && $user->is_completed) {
                    return $this->error([], 'The email address already exists, please choose a different one or contact support.', 422);
                }

                // Prepare user data
                $userData = $request->only([
                    'email',
                ]);

                $userData = [
                    'email' => $request->input('email'),
                ];

                $userData['role_id'] = RolesEnum::patient;

                // Create or update user
                if (!$user) {
                    $user = User::create($userData);
                    $user->accessToken = $user->createToken('api')->accessToken;
                    return $this->success(new PatientResource($user), 'User created successfully.');
                } else {
                    $user->update($userData);
                    $user->accessToken = $user->createToken('api')->accessToken;
                    return $this->success(new PatientResource($user), 'User updated successfully.');
                }
            });
        } catch (\Exception $e) {
            return $this->exception($e);
        }
    }
}
