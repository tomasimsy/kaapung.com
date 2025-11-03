<nav class="navbar navbar-expand-md navbar-light  navbar_custom   py-2 py-md-0">
    <div class="container ">
        <!-- logo only show on mobile -->
        <a href="{{ route('home') }}">
            <img class="mobile_logo d-md-none" src="assets/logo/OSR_logo_white.png"
                alt="OneSquare roofing logo" title="OneSquare Roofing Logo"></a>
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse navbar_colapse_custom ps-3  py-0"
            id="navbarSupportedContent">
            <ul
                class="navbar-nav mb-lg-0  flex-grow-1 fw-bolder gap-5 d-flex align-items-center justify-content-end  text-uppercase">
                <li class="nav-item  ">
                    <x-nav-link  href="{{ route('home') }}" :active="request()->routeIs('home')">
                        {{ __('Home') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link  href="{{ route('commercial_roofs') }}" :active="request()->routeIs('commercial_roofs')">
                        {{ __('Commercial Roofs') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link  href="{{ route('service_area') }}" :active="request()->routeIs('service_area')">
                        {{ __('Service Area') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    {{-- <a class="nav-link link-secondary " href="http://www.onesquareroof.com/">Home</a> --}}
                    <x-nav-link  href="{{ route('about_us') }}" :active="request()->routeIs('about_us')">
                        {{ __('About Us') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link  href="{{ route('contact_us') }}" :active="request()->routeIs('contact_us')">
                        {{ __('Contact Us') }}
                    </x-nav-link>
                </li>
                 {{-- <li class="nav-item  flex-grow-1">
                    <x-nav-link  href="{{ route('create') }}" :active="request()->routeIs('create')">
                        {{ __('create') }}
                    </x-nav-link>
                </li> --}}
                <li>
                    @if (Route::has('login'))
                    <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Create Work</a>
                        @else
                            <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>

                            {{-- @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                            @endif --}}
                        @endauth
                    </div>
                    @endif
                </li>
                <li class="nav-item  d-none d-md-block ">
                    <a class="nav-link text-uppercase sub_heading text-white px-3 bg-secondary"
                        href="{{ route('freequote') }}" title="Free Inspection">Free inspection</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
{{-- Fixed bottom mobile Nav  --}}
<nav class="fixed-bottom mb-2" id="bottom-nav">
    <div class="container col-sm-4 gap-2 d-flex justify-content-end d-md-none ">
        {{-- <a class="btn btn-secondary btn-sm p-2 px-4 fw-bold" href="mailto:OneSquareRoof@gmail.com" >Email</a> --}}
<a class="btn btn-primary btn-sm p-2 px-4 fw-bold"  href="{{ route('freequote') }}"> {{ "Free Quote" }}</a>
        <a class="btn btn-primary btn-sm p-2 px-4 fw-bold"  href="tel:7043034112"> {{ "Call Us" }}</a>
    </div>
</nav>
