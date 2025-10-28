<div x-data="{ open: false }" x-init="$watch('open', value => { 
         if (value) { 
             document.body.classList.add('mobile-menu-open') 
         } else { 
             document.body.classList.remove('mobile-menu-open') 
         } 
     })">
    <!-- Mobile menu button -->
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button @click="open = !open"
            class="p-2 rounded-md bg-white border border-gray-200 text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </button>
    </div>

    <!-- Overlay for mobile -->
    <div x-show="open" @click="open = false" x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 lg:hidden">
    </div>
    {{-- x-data="{ open: false }" --}}
    <aside
        class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-200 ease-in-out"
        :class="{'translate-x-0': open, '-translate-x-full': !open}">
        <div class="flex flex-col h-full">
            <!-- Logo Section -->
            <div class="flex items-center justify-between h-16 px-6 border-b border-gray-200">
                @auth
                    @php
                        $user = auth()->user();
                        $role = $user->getUserRole();
                        $logoRoute = match ($role) {
                            'superAdmin' => route('super-admin.dashboard'),
                            'admin' => route('admin.dashboard'),
                            default => route('user.dashboard')
                        };
                    @endphp
                    <a href="{{ $logoRoute }}" @click="open = false" class="flex items-center space-x-3">
                        <x-application-logo class="block h-8 w-auto fill-current text-gray-800" />
                        <span class="text-lg font-bold text-gray-800">StudentHub</span>
                    </a>
                @else
                    <a href="/" @click="open = false" class="flex items-center space-x-3">
                        <x-application-logo class="block h-8 w-auto fill-current text-gray-800" />
                        <span class="text-lg font-bold text-gray-800">StudentHub</span>
                    </a>
                @endauth
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                @auth
                    @php
                        $user = auth()->user();
                        $role = $user->getUserRole();
                    @endphp

                    @if($role === 'super_admin' || $user->isSuperAdmin())
                        <div class="mb-6">
                            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Dashboard</h3>
                            <div class="space-y-1">
                                <a href="{{ route('super-admin.dashboard') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.dashboard') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2V5a2 2 0 012-2h14a2 2 0 012 2v2">
                                        </path>
                                    </svg>
                                    Dashboard
                                </a>
                            </div>
                        </div>

                        <!-- USER MANAGEMENT -->
                        <div class="mb-6">
                            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">User Management
                            </h3>
                            <div class="space-y-1">
                                <a href="{{ route('super-admin.users.index') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.users*') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                                        </path>
                                    </svg>
                                    Users
                                </a>

                                <a href="{{ route('super-admin.users.create') }}" @click="open = false"
                                    class="flex items-center px-4 py-2 ml-4 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.users.create') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add New User
                                </a>
                            </div>
                        </div>

                        <!-- CONTENT MANAGEMENT -->
                        <div class="mb-6">
                            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Content
                                Management</h3>
                            <div class="space-y-1">
                                <!-- Categories -->
                                <a href="{{ route('super-admin.categories.index') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.categories*') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                        </path>
                                    </svg>
                                    Categories
                                </a>

                                <!-- Exams -->
                                <a href="{{ route('super-admin.exams.index') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.exams*') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    Exams
                                </a>

                                <!-- Questions -->
                                <a href="{{ route('super-admin.questions.index') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.questions*') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    Questions
                                </a>

                                <!-- Sub-navigation for Questions -->
                                @if(request()->routeIs('super-admin.questions*'))
                                    <div class="ml-8 space-y-1">
                                        <a href="{{ route('super-admin.questions.create') }}" @click="open = false"
                                            class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.questions.create') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Add Question
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- ANALYTICS & REPORTS -->
                        <div class="mb-6">
                            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Analytics &
                                Reports</h3>
                            <div class="space-y-1">
                                <a href="{{ route('super-admin.analytics.index') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.analytics.index') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                        </path>
                                    </svg>
                                    Analytics
                                </a>

                                <a href="{{ route('super-admin.analytics.performance') }}" @click="open = false"
                                    class="flex items-center px-4 py-2 ml-4 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.analytics.performance') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                    Performance
                                </a>

                                <a href="{{ route('super-admin.analytics.trends') }}" @click="open = false"
                                    class="flex items-center px-4 py-2 ml-4 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.analytics.trends') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                                        </path>
                                    </svg>
                                    Trends
                                </a>

                                <a href="{{ route('super-admin.analytics.reports') }}" @click="open = false"
                                    class="flex items-center px-4 py-2 ml-4 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.analytics.reports') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    Reports
                                </a>
                            </div>
                        </div>

                        <!-- SYSTEM MONITORING -->
                        <div class="mb-6">
                            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">System Monitoring
                            </h3>
                            <div class="space-y-1">
                                <a href="{{ route('super-admin.monitoring.system-health') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.monitoring.system-health') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                        </path>
                                    </svg>
                                    System Health
                                    <span class="ml-auto w-3 h-3 bg-green-400 rounded-full"></span>
                                </a>

                                <a href="{{ route('super-admin.monitoring.live') }}" @click="open = false"
                                    class="flex items-center px-4 py-2 ml-4 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.monitoring.live') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                        </path>
                                    </svg>
                                    Live Monitor
                                </a>

                                <a href="{{ route('super-admin.monitoring.audit-logs') }}" @click="open = false"
                                    class="flex items-center px-4 py-2 ml-4 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.monitoring.audit-logs') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    Audit Logs
                                </a>
                            </div>
                        </div>

                        <!-- SYSTEM ADMINISTRATION -->
                        <div class="mb-6 border-t border-gray-200 pt-4">
                            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">System
                                Administration</h3>
                            <div class="space-y-1">
                                <a href="{{ route('super-admin.system') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.system') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    System Settings
                                </a>

                                <a href="{{ route('super-admin.admin') }}" @click="open = false"
                                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('super-admin.admin') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-500' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                        </path>
                                    </svg>
                                    Admin Management
                                </a>
                            </div>
                        </div>
                    @elseif($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6a2 2 0 01-2 2H10a2 2 0 01-2-2V5z"></path>
                            </svg>
                            Admin Dashboard
                        </a>

                        <a href="{{ route('admin.users') }}"
                            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.users') ? 'bg-indigo-50 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                                </path>
                            </svg>
                            Users
                        </a>

                        <a href="{{ route('admin.content') }}"
                            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.content') ? 'bg-indigo-50 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Content
                        </a>
                    @elseif ($role === 'user')
                        <a href="{{ route('user.dashboard') }}"
                            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('user.dashboard') ? 'bg-indigo-50 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6a2 2 0 01-2 2H10a2 2 0 01-2-2V5z"></path>
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('user.preferences') }}"
                            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('user.preferences') ? 'bg-indigo-50 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6a2 2 0 01-2 2H10a2 2 0 01-2-2V5z"></path>
                            </svg>
                            Preferences
                        </a>
                        <a href="{{ route('user.settings') }}"
                            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('user.settings') ? 'bg-indigo-50 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Settings
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" @click="open = false"
                        class="flex items-center px-4 py-3 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                            </path>
                        </svg>
                        Login
                    </a>
                    <a href="{{ route('register') }}" @click="open = false"
                        class="flex items-center px-4 py-3 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                            </path>
                        </svg>
                        Register
                    </a>
                @endauth
            </nav>

            <!-- User Profile Section -->
            @auth
                <div class="border-t border-gray-200 p-4">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="flex-shrink-0">
                            {{-- <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-700">{{ substr(Auth::user()->name, 0, 2)
                                    }}</span>
                            </div> --}}
                            <img src="{{ asset('storage/' . auth()->user()->profile->avatar) }}" alt="Avatar"
                                class="w-10 h-10 rounded-full object-cover border-2 border-purple-300">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            @if(auth()->user()->isSuperAdmin())
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    Super Admin
                                </span>
                            @elseif(auth()->user()->isRegularAdmin())
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Admin
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    User
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-1">
                        <a href="{{ route('profile.edit') }}" @click="open = false"
                            class="flex items-center w-full px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" @click="open = false"
                                class="flex items-center w-full px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </aside>

</div>

<style>
    /* Custom styles for mobile menu */
    .mobile-menu-open {
        overflow: hidden;
    }

    /* Smooth animations */
    .transition-colors {
        transition-property: background-color, border-color, color, fill, stroke;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Active state styling */
    .border-r-4 {
        border-right-width: 4px;
    }

    /* Hover animations */
    .hover\:text-indigo-600:hover {
        color: rgb(79 70 229);
    }

    .hover\:bg-gray-100:hover {
        background-color: rgb(243 244 246);
    }

    .hover\:bg-gray-50:hover {
        background-color: rgb(249 250 251);
    }

    .hover\:bg-red-50:hover {
        background-color: rgb(254 242 242);
    }

    .hover\:text-red-600:hover {
        color: rgb(220 38 38);
    }
</style>