@extends('layouts.master-without-nav')
@section('title', 'Sing up')
@section('content')
<div class="auth-page-wrapper flex w-screen h-screen overflow-hidden">

    <div class="auth-page-cover w-2/5 h-screen d-none d-md-flex items-center justify-center">
        <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt="" style="width: 300px; object-fit: contain; ">
    </div>
    <div class="auth-page-form md:w-4/7 w-full bg-white">

        <div class="card card-body h-100 bg-none">
            <div class="w-full max-w-sm m-auto">
                <h4 class="text-xl mb-1 font-semibold">
                    Sign Up
                </h4>
                <form class="space-y-4 md:space-y-6" action="#">

                    <div class="grid grid-cols-2 gap-3">
                        <div class="mt-2">
                            <label for="first_name" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">First Name</label>
                            <input type="text" name="first_name" id="first_name" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-violet-600 focus:border-violet-600 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="John" required="">
                        </div>
                        <div class="mt-2">
                            <label for="last_name" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Last Name</label>
                            <input type="text" name="last_name" id="last_name" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-violet-600 focus:border-violet-600 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Smith" required="">
                        </div>
                    </div>

                    <div class="mt-2">
                        <label for="email" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Work Email</label>
                        <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-violet-600 focus:border-violet-600 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="name@company.com" required="">
                    </div>
                    <div class="mt-2">
                        <label for="company_name" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Company</label>
                        <input type="text" name="company_name" id="company_name" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-violet-600 focus:border-violet-600 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Company Name" required="">
                    </div>
                    <div class="mt-2">
                        <label for="phone_number" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Phone Number</label>
                        <input type="text" name="phone_number" id="phone_number" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-violet-600 focus:border-violet-600 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="111-111-1111" required="">
                    </div>
                    <div class="mt-2">
                        <label for="password" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                        <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-violet-600 focus:border-violet-600 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                    </div>
                    <div class="flex items-center">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                              <input id="is_agree" aria-describedby="is_agree" type="checkbox" class="w-4 h-4 border border-violet-300 rounded bg-violet-50 focus:ring-3 focus:ring-violet-300 dark:bg-gray-700 dark:border-violet-600 dark:focus:ring-violet-600 dark:ring-offset-violet-800" required="">
                            </div>
                            <div class="ml-3 text-xs font-medium">
                              <label for="is_agree" class="text-black-400 dark:text-black-300">
                                By checking the box, you are confirming you have read and agree to our
                                <a href="" class="text-violet-600 hover:underline">Terms & Conditions</a>
                                and
                                <a href="" class="text-violet-600 hover:underline">Privacy Policy</a>.
                              </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full text-dark hover:text-white btn-primary focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-300 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Sign Up</button>

                    <p class="text-xs font-light text-gray-500 dark:text-gray-400">
                        Already a member?
                        <a href="{{ route('login') }}" class="font-medium text-violet-600 hover:underline dark:text-violet-500">
                            Sign In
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
