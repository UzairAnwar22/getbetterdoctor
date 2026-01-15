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
                    Reset Password
                </h4>
                <form class="space-y-4 md:space-y-6" action="#">
                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">New Password</label>
                        <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-violet-600 focus:border-violet-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                    </div>

                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Confirm Password</label>
                        <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-violet-600 focus:border-violet-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                    </div>

                    <button type="submit" class="w-full text-white bg-violet-600 hover:bg-violet-700 focus:ring-4 focus:outline-none focus:ring-violet-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-violet-600 dark:hover:bg-violet-700 dark:focus:ring-violet-800">
                        Update Password
                    </button>

                    <p class="text-xs font-light text-gray-500 dark:text-gray-400">
                        <a href="" class="font-medium text-violet-600 hover:underline dark:text-violet-500">
                            Back to login
                        </a>
                    </p>

                </form>
            </div>
        </div>

    </div>

</div>
@endsection
@section('script')
@endsection
