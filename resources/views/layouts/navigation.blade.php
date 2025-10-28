<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    @auth
                        @php
                            $user = auth()->user();
                            $role = $user->getUserRole();
                            $logoRoute = match ($role) {
                                'super_admin' => route('super-admin.dashboard'),
                                'admin' => route('admin.dashboard'),
                                default => route('dashboard')
                            };
                        @endphp
                        <a href="{{ $logoRoute }}" class="flex items-center space-x-3">
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                            <span class="text-xl font-bold text-gray-800">StudentHub</span>
                        </a>
                    @else
                        <a href="/" class="flex items-center space-x-3">
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                            <span class="text-xl font-bold text-gray-800">StudentHub</span>
                        </a>
                    @endauth
                </div>

                <!-- Navigation Links -->
                {{-- <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div> --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @auth
                        @php
                            $user = auth()->user();
                            $role = $user->getUserRole();
                            $dashboardRoute = match ($role) {
                                'super_admin' => route('super-admin.dashboard'),
                                'admin' => route('admin.dashboard'),
                                'user' => route('user.dashboard'),
                                default => route('dashboard')
                            };
                            $dashboardLabel = match ($role) {
                                'super_admin' => '👑 Super Admin',
                                'admin' => '⚡ Admin Panel',
                                'user' => '📊 User Dashboard',
                                default => '📊 Dashboard'
                            };
                        @endphp

                        <x-nav-link :href="$dashboardRoute" :active="request()->routeIs('dashboard') || request()->routeIs('super-admin.dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('user.dashboard')">
                            {{ $dashboardLabel }}
                        </x-nav-link>

                        {{-- Add role-specific navigation links --}}
                        @if($role === 'super_admin')
                            {{-- <x-nav-link :href="route('super-admin.dashboard')"
                                :active="request()->routeIs('super-admin.dashboard')">
                                👑 Super Admin Dashboard
                            </x-nav-link> --}}
                            <x-nav-link :href="route('super-admin.system')" :active="request()->routeIs('super-admin.system')">
                                🛠️ System
                            </x-nav-link>
                            <x-nav-link :href="route('super-admin.users.index')"
                                :active="request()->routeIs('super-admin.users.*')">
                                👥 Users
                            </x-nav-link>
                            <x-nav-link :href="route('super-admin.analytics.index')"
                                :active="request()->routeIs('super-admin.analytics.*')">
                                📈 Analytics
                            </x-nav-link>
                        @elseif($role === 'admin')
                            <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                                👥 Users
                            </x-nav-link>
                            <x-nav-link :href="route('admin.content')" :active="request()->routeIs('admin.content')">
                                📝 Content
                            </x-nav-link>
                        @elseif($role === 'user')
                            <x-nav-link :href="route('user.profile')" :active="request()->routeIs('user.profile')">
                                👤 My Profile
                            </x-nav-link>
                            <x-nav-link :href="route('user.settings')" :active="request()->routeIs('user.settings')">
                                ⚙️ Settings
                            </x-nav-link>
                            <x-nav-link :href="route('user.dashboard')" :active="request()->routeIs('user.dashboard')">
                                📊 User Dashboard
                            </x-nav-link>
                        @endif
                    @else
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            {{-- <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div> --}}
            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-700">Login</a>
                        <a href="{{ route('register') }}" class="text-gray-500 hover:text-gray-700">Register</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    {{-- <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
            @else
            <div class="px-4 space-y-2">
                <x-responsive-nav-link :href="route('login')">Login</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">Register</x-responsive-nav-link>
            </div>
            @endauth
        </div>
    </div> --}}
    {{-- filepath: /Users/macbook/Documents/php-learn/project/mock/resources/views/layouts/navigation.blade.php --}}
    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if(auth()->user()->isSuperAdmin() || $role === 'super_admin')
                    <x-responsive-nav-link :href="route('super-admin.dashboard')"
                        :active="request()->routeIs('super-admin.dashboard')">
                        👑 Super Admin Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('super-admin.system')"
                        :active="request()->routeIs('super-admin.system')">
                        🛠️ System Control
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('super-admin.users.index')" :active="request()->routeIs('super-admin.users')">
                        👥 Manage Users
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('super-admin.analytics.index')" :active="request()->routeIs('super-admin.analytics*')">
                        📊 Analytics
                    </x-responsive-nav-link>
                @elseif(auth()->user()->isRegularAdmin())
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        ⚡ Admin Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                        👥 Manage Users
                    </x-responsive-nav-link>
                @elseif(auth()->user()->isUser())
                    <x-responsive-nav-link :href="route('user.dashboard')" :active="request()->routeIs('user.dashboard')">
                        📊 User Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('user.profile')" :active="request()->routeIs('user.profile')">
                        👤 My Profile
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('user.settings')" :active="request()->routeIs('user.settings')">
                        ⚙️ Settings
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        📊 Dashboard
                    </x-responsive-nav-link>
                @endif
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    @if(auth()->user()->isSuperAdmin())
                        <div class="font-medium text-xs text-purple-600">👑 Super Admin</div>
                    @elseif(auth()->user()->isRegularAdmin())
                        <div class="font-medium text-xs text-red-600">⚡ Admin</div>
                    @else
                        <div class="font-medium text-xs text-blue-600">👤 User</div>
                    @endif
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        👤 {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            🚪 {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 space-y-2">
                    <x-responsive-nav-link :href="route('login')">🔑 Login</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">📝 Register</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>