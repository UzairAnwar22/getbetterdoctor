<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex align-items-center">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="#" class="logo">
                        <span class="logo-sm">
                            <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt="" style="width:120px">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt=""
                                style="width: 207px;height: 49px;margin:10px auto;object-fit: contain;">
                        </span>
                    </a>
                </div>

                <button type="button"
                    class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger material-shadow-none"
                    id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                @isset($breadCrumbItems)
                    <x-breadcrumb :breadCrumbItems="$breadCrumbItems" />
                @endisset

            </div>


            <div class="d-flex align-items-center">

                <nav class="">
                    <div class="max-w-screen-xl px-4 py-3 mx-auto">
                        <div class="flex items-center">
                            <ul
                                class="flex items-center flex-row font-medium mt-0 space-x-4 rtl:space-x-reverse text-sm">
                                {{-- <li class="text-primary font-semibold text-lg">
                                    <span></span>
                                </li> --}}
                                {{-- <li>
                                    <a href="#" class="text-gray-900 dark:text-white hover:underline" aria-current="page">Settings</a>
                                </li>
                                <li>
                                    <a href="#" class="text-gray-900 dark:text-white hover:underline">Api</a>
                                </li>
                                <li>
                                    <a href="#" class="text-gray-900 dark:text-white hover:underline">Help</a>
                                </li> --}}
                                @auth
                                    <li class="text-gray-900 dark:text-white flex gap-2">
                                        <span>
                                            {{ !auth()->user()->name
                                                ? implode(' ', array_filter([auth()->user()->first_name, auth()->user()->last_name]))
                                                : auth()->user()->name }}
                                        </span>
                                    </li>
                                @endauth
                            </ul>
                        </div>
                    </div>

                </nav>

                <div class="flex items-center md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                    <button type="button"
                        class="flex text-sm bg-gray-800 rounded-full md:me-0 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600"
                        id="user-menu-button" aria-expanded="false" data-dropdown-toggle="user-dropdown"
                        data-dropdown-placement="bottom">
                        <span class="sr-only">Open user menu</span>
                        <img class="w-8 h-8 rounded-full" src="{{ auth()->user()->avatar }}" alt="user photo">
                    </button>
                    <!-- Dropdown menu -->
                    <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-lg shadow dark:bg-gray-700 dark:divide-gray-600"
                        id="user-dropdown">
                        @auth
                        <div class="px-4 py-3">
                            <p class="block text-sm text-gray-900 dark:text-white">
                                <span>
                                    {{ !auth()->user()->name
                                        ? implode(' ', array_filter([auth()->user()->first_name, auth()->user()->last_name]))
                                        : auth()->user()->name }}
                                </span>
                            </p>
                            <span
                                class="block text-sm  text-gray-500 truncate dark:text-gray-400">{{ auth()->user()->email }}</span>
                        </div>
                        <ul class="py-2" aria-labelledby="user-menu-button">
                             <li>  
                                <a href="{{ route('change-password') }}" class="w-full block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white text-left" aria-current="page">Change
                                        Pasword</a>                             
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="post" class="w-full">
                                    @csrf
                                    <button type="submit"
                                        class="w-full block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white text-left">Sign
                                        out</button>
                                </form>
                            </li>
                        </ul>
                        @endauth
                    </div>
                </div>

            </div>
        </div>
    </div>
</header>

<!-- removeNotificationModal -->
<div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="NotificationModalbtn-close"></button>
            </div>
            <div class="modal-body">
                <div class="mt-2 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                    <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                        <h4>Are you sure ?</h4>
                        <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                    </div>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete It!</button>
                </div>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
