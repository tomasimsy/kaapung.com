<nav class="navbar navbar-expand-md navbar-light navbar_custom py-2 py-md-0">
    <div class="container">
        <!-- logo only show on mobile -->
        <a href="{{ route('home') }}">
            <img class="mobile_logo d-md-none" src="assets/logo/OSR_logo_white.png" alt="OneSquare roofing logo" title="OneSquare Roofing Logo">
        </a>
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse navbar_colapse_custom ps-3 py-0" id="navbarSupportedContent">
            <!-- Menu items -->
            <ul class="navbar-nav mb-lg-0 fw-bolder gap-5 d-flex align-items-center justify-content-end text-uppercase text-nowrap">
                <li class="nav-item border-bottom">
                    <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                        {{ __('Home') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link href="{{ route('commercial_roofs') }}" :active="request()->routeIs('commercial_roofs')">
                        {{ __('Commercial Roofs') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link href="{{ route('service_area') }}" :active="request()->routeIs('service_area')">
                        {{ __('Service Area') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link href="{{ route('about_us') }}" :active="request()->routeIs('about_us')">
                        {{ __('About Us') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link href="{{ route('contact_us') }}" :active="request()->routeIs('contact_us')">
                        {{ __('Contact Us') }}
                    </x-nav-link>
                </li>

                <!-- Login/Logout dropdown for authenticated users -->
                @if (Route::has('login'))
                    <li class="nav-item dropdown  ">
                        <a class="nav-link dropdown-toggle  " href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @auth
                                {{ Auth::user()->name }} <!-- Display logged-in user's name -->
                            @else
                                {{ __('Account') }} <!-- Display "Account" for logged-out users -->
                            @endauth
                        </a>
                        <ul class="dropdown-menu  bg-primary" aria-labelledby="navbarDropdown">
                            @auth
                                <li>
                                    <a class="dropdown-item" href="{{ url('/dashboard') }}">
                                        {{ __('Create Work') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ url('/work_table') }}">
                                        {{ __('Work Table') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ url('/transaction') }}">
                                        {{ __('Transaction') }}
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            @else
                                <li>
                                    <a class="dropdown-item" href="{{ route('login') }}">
                                        {{ __('Log in') }}
                                    </a>
                                </li>
                            @endauth
                        </ul>
                    </li>
                @endif

                <li class="nav-item d-none d-md-block">
                    <a class="nav-link text-uppercase sub_heading text-white px-3 bg-secondary" target="_blank" href="{{ route('freequote') }}" title="Free Inspection">Free inspection</a>
                </li>
            </ul>
        </div>
    </div>
</nav>



<!-- Fixed bottom mobile Nav -->
<nav class="fixed-bottom mb-2" id="bottom-nav">
    <div class="container col-sm-4 gap-2 d-flex justify-content-end d-md-none">
        <a class="btn btn-primary btn-sm p-2 px-4 fw-bold" href="{{ route('freequote') }}">Free Quote</a>
        <a class="btn btn-primary btn-sm p-2 px-4 fw-bold" href="tel:7049533869">Call Us</a>
    </div>
</nav>
