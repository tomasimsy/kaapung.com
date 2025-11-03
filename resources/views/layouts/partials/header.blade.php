<header class="flex items-center justify-between py-3 px-6 border-b border-gray-100">
    <div id="header-left" class="flex items-center">
        <a href="{{ route('home') }}" class="hred">
            <x-application-mark />
        </a>
        <div class="top-menu ml-10">
            <div class="flex space-x-4">
                {{-- <li>
                    <a class="flex space-x-2 items-center hover:text-yellow-900 text-sm text-yellow-500"
                        href="http://127.0.0.1:8000">
                        Home
                    </a>
                </li> --}}
                <x-nav-link  href="{{ route('home') }}" :active="request()->routeIs('home')">
                    {{ __('Home') }}
                </x-nav-link>
                <x-nav-link  href="{{ route('posts') }}" :active="request()->routeIs('posts')">
                    {{ __('Posts') }}
                </x-nav-link>
                {{-- <x-nav-link  href="{{ route('admin') }}" :active="request()->routeIs('admin')">
                    {{ __('Admin') }}
                </x-nav-link> --}}
                {{-- <x-nav-link  href="{{ route('guest') }}" :active="request()->routeIs('guest')">
                    {{ __('Guest') }}
                </x-nav-link>
                <x-nav-link  href="{{ route('student') }}" :active="request()->routeIs('student')">
                    {{ __('Student') }}
                </x-nav-link> --}}
            </div>
        </div>
    </div>
    <div id="header-right" class="flex items-center md:space-x-6">
        @include('layouts.partials.header-right-guest')
        @include('layouts.partials.header-right-auth')
    </div>
</header>
