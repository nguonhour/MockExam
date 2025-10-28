<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Super Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Dashboard Content --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        {{-- Metrics Cards --}}
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-500 bg-opacity-75">
                                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="mx-5">
                                    <h4 class="text-2xl font-semibold text-gray-700">{{ $metrics['total_users'] ?? 0 }}
                                    </h4>
                                    <div class="text-gray-500">Total Users</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-green-500 bg-opacity-75">
                                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="mx-5">
                                    <h4 class="text-2xl font-semibold text-gray-700">{{ $metrics['total_exams'] ?? 0 }}
                                    </h4>
                                    <div class="text-gray-500">Total Exams</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-yellow-500 bg-opacity-75">
                                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="mx-5">
                                    <h4 class="text-2xl font-semibold text-gray-700">
                                        {{ $metrics['total_questions'] ?? 0 }}
                                    </h4>
                                    <div class="text-gray-500">Total Questions</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-purple-500 bg-opacity-75">
                                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="mx-5">
                                    <h4 class="text-2xl font-semibold text-gray-700">
                                        {{ $metrics['total_attempts'] ?? 0 }}
                                    </h4>
                                    <div class="text-gray-500">Total Attempts</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                            <div class="space-y-2">
                                <a href="{{ route('super-admin.users.create') }}"
                                    class="block text-blue-600 hover:text-blue-800">→ Add New User</a>
                                <a href="{{ route('super-admin.questions.create') }}"
                                    class="block text-blue-600 hover:text-blue-800">→ Create Question</a>
                                <a href="{{ route('super-admin.exams.create') }}"
                                    class="block text-blue-600 hover:text-blue-800">→ Create Exam</a>
                                <a href="{{ route('super-admin.categories.create') }}"
                                    class="block text-blue-600 hover:text-blue-800">→ Add Category</a>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold mb-4">Recent Users</h3>
                            <div class="space-y-2">
                                @if(isset($recentUsers) && $recentUsers->count() > 0)
                                    @foreach($recentUsers as $user)
                                        <div class="text-sm">
                                            <span class="font-medium">{{ $user->name }}</span>
                                            <span class="text-gray-500">{{ $user->email }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-gray-500">No recent users</p>
                                @endif
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold mb-4">System Status</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span>System Health</span>
                                    <span class="text-green-600">✓ Online</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Database</span>
                                    <span class="text-green-600">✓ Connected</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Cache</span>
                                    <span class="text-green-600">✓ Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>