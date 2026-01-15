<div class="navbar w-nav">
    <div class="nav-container w-container">
        <a href="{{ env('APP_URL') }}" class="flex items-center space-x-2" style="min-width: 13rem;">
            <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt="Better Doctor Logo">
        </a>
        <nav role="navigation" class="nav-menu w-nav-menu" id="nav-menu">
            <ul class="nav-menu-list">
                <li class="nav-menu-item">
                    <a href="{{ route('web.treatments') }}" class="nav-link" id="dropdownTreatmentButton">
                        <span>
                            Treatments
                            <i class="fa fa-chevron-down" aria-hidden="true"></i>
                        </span>
                    </a>
                    <ul class="submenu-list" id="treatmentsMenuDropdown">
                        @php
                            $treatments = \App\Models\Treatment::select('name', 'slug')
                                ->where('status', 1)
                                ->where('is_show_menu', 1)
                                ->orderBy('id', 'desc')
                                ->get();
                        @endphp

                        @foreach($treatments as $treatment)
                            <li>
                                <a href="{{ route('web.treatments.by-slug', $treatment->slug) }}" class="nav-link submenu-link">{{ $treatment->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-menu-item"><a href="{{ route('web.aboutUS') }}" class="nav-link w-nav-link">About</a></li>
                <li class="nav-menu-item"><a href="{{ route('web.faq') }}" class="nav-link w-nav-link">FAQ</a></li>
                <li class="nav-menu-item"><a href="{{ route('web.contactUS') }}" class="nav-link w-nav-link">Contact Us</a></li>
                <li class="nav-menu-item"><a href="{{ route('web.blogs') }}" class="nav-link w-nav-link">Blog</a></li>
            </ul>
            @guest
            <div class="btn-auth-group" style="justify-content: flex-end;">
                <a role="button" href="{{ route('patient.login') }}" class="btn fw-semibold">Login</a>
            </div>
            @endguest
        </nav>
        <div class="toggle-menu">
            <button class="mobile-toggle-menu" id="toggleMobileMenu">
                <i class="fa fa-solid fa-bars"></i>
            </button>
            @auth
            <div class="btn-auth-group" style="justify-content: flex-end;">
                <button id="dropdownUserAvatarButton" data-dropdown-toggle="dropdownAvatar" class="flex text-sm bg-gray-800 rounded-full md:me-0 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" type="button">
                    <span class="sr-only">Open user menu</span>
                    <img class="w-8 h-8 rounded-full" src="{{ auth()->user()->avatar }}" alt="user photo">
                </button>
                <!-- Dropdown menu -->
                <div id="dropdownAvatar" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700 dark:divide-gray-600">
                    <div class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                        <div>{{ auth()->user()->name }}</div>
                        <div class="font-medium truncate">{{ auth()->user()->email }}</div>
                    </div>
                    <ul class="py-2 text-sm text-gray-700 list-none" aria-labelledby="dropdownUserAvatarButton">
                        <li>
                        <a href="{{ route('home') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">Dashboard</a>
                        </li>
                    </ul>
                    <div class="py-2">
                        <form action="{{ route('logout') }}" method="post" class="w-full">
                            @csrf
                            <button type="submit" class="w-full block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 text-left">Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth
        </div>
    </div>
</div>
<script>
    $(function() {
        function handleResize() {
            if ($(window).width() < 992) {
                $('#dropdownTreatmentButton').removeAttr('data-dropdown-toggle').removeAttr(
                    'data-dropdown-trigger');
                $('#treatmentsMenuDropdown').removeAttr('aria-labelledby').removeClass('hidden');
            } else {
                $('#dropdownTreatmentButton').attr('data-dropdown-toggle', 'dropdown').attr(
                    'data-dropdown-trigger', 'hover');
                $('#treatmentsMenuDropdown').attr('aria-labelledby', 'dropdownTreatmentButton').addClass(
                    'hidden');
            }
        }

        $('#toggleMobileMenu').on('click', function(e) {
            e.preventDefault();
            $('#nav-menu').toggleClass('mobile-menu');
        });

        //$(window).resize(handleResize);
        //handleResize();
    });
</script>
