{{-- <nav class="-mx-3 flex flex-1 justify-end">
    @auth
    <a href="{{ url('/dashboard') }}"
        class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
        Dashboard
    </a>
    @else
    <div class="flex items-center space-x-4">

        <a href="{{ route('login') }}"
            class=" rounded-lg border-2 hover:bg-gray-900 hover:text-white dark:hover:bg-white dark:hover:text-black px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
            Log in
        </a>

        @if (Route::has('register'))
        <a href="{{ route('register') }}"
            class="rounded-lg border-2 hover:bg-green-900 hover:text-white dark:hover:bg-green-600 dark:hover:text-black px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
            Register
        </a>
        @endif
    </div>
    @endauth
</nav> --}}
<nav class="bg-white border-gray-200 dark:bg-gray-900">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="{{ asset('images/studentlogo.png') }}" class="h-8" alt="StudentHub Logo"
                aria-label="StudentHub Logo" />
            <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">StudentHub</span>
        </a>
        
        <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
            {{-- @auth
                <a href="{{ url('/dashboard') }}"
                    class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                    Dashboard
                </a>
            @else --}}
            @auth
                @php
                    $user = auth()->user();
                    $role = $user->getUserRole();
                @endphp
                
                <div class="relative inline-block text-left" x-data="{ open: false }">
                    <button @click="open = !open" 
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white inline-flex items-center">
                        @switch($role)
                            @case('super_admin')
                                👑 Super Admin
                                @break
                            @case('admin')
                                ⚡ Admin
                                @break
                            @default
                                📊 Dashboard
                        @endswitch
                        <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false" 
                         class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                        <div class="py-1">
                            @if($role === 'super_admin')
                                <a href="{{ route('super-admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    🛠️ Super Admin Panel
                                </a>
                                <a href="{{ route('super-admin.system') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    👑 System Control
                                </a>
                                <a href="{{ route('super-admin.analytics.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    📊 Analytics
                                </a>
                            @elseif($role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Admin Dashboard
                                </a>
                                <a href="{{ route('admin.users') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Manage Users
                                </a>
                                <a href="{{ route('admin.content') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Content Management
                                </a>
                            @elseif ($role === 'user')
                                <a href="{{ route('user.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    📊 User Dashboard
                                </a>
                                <a href="{{ route('user.preferences') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    🎛️ Preferences
                                </a>
                                <a href="{{ route('user.settings') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    ⚙️ Settings
                                </a>
                            @endif
                            
                            <div class="border-t border-gray-100"></div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                👤 Profile Settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex items-center space-x-4">
                    <a {{-- href="{{ route('login') }}" --}} data-modal-target="authentication-modal"
                        data-modal-toggle="authentication-modal"
                        class=" rounded-lg border-2 hover:bg-gray-900 hover:text-white dark:hover:bg-gray-600 dark:hover:text-black px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                        Log in
                    </a>
                    @include('livewire.pages.auth.loginModal')

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="rounded-lg border-2 hover:bg-green-900 hover:text-white dark:hover:bg-green-600 dark:hover:text-black px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                            Register
                        </a>
                        {{-- @include('livewire.pages.auth.registerModal') --}}
                    @endif
                </div>
            @endauth
            <button data-collapse-toggle="navbar-cta" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                aria-controls="navbar-cta" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
        </div>
        <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-cta">
            <ul
                class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
                <li>
                    {{-- <a href="/"
                        class="{{ request()->is(patterns: '/') ? 'block py-2 px-3 md:p-0 text-white bg-blue-700 rounded-sm md:bg-transparent md:text-blue-700 md:dark:text-blue-500' : 'block py-2 px-3 md:p-0 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700' }}"
                        aria-current="page">Home</a> --}}
                    <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                </li>
                <li>
                    <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
                </li>
                <li>
                    <x-nav-link href="/services" :active="request()->is('services')">Services</x-nav-link>
                </li>
                <li>
                    <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
                </li>
            </ul>
        </div>
    </div>
</nav>
