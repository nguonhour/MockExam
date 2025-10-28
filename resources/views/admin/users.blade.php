{{-- filepath: /Users/macbook/Documents/php-learn/project/mock/resources/views/admin/users.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($error ?? false)
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $error }}
                </div>
            @endif

            @if(($api_available ?? true) && !empty($users ?? []))
                <!-- Header with Add User Button -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-medium">Users</h3>
                                <p class="text-gray-600 text-sm">Manage all system users</p>
                            </div>
                            <a href="{{ route('admin.users.create') }}"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Add New User
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Search and Filters -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <form method="GET" action="{{ route('admin.users') }}" class="flex gap-4">
                            <div class="flex-1">
                                <input type="text" name="search" placeholder="Search users..."
                                    value="{{ request('search') }}" class="w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                            <button type="submit"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Search
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            User</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Email</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Created</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @if(!empty($users['users']))
                                        @foreach($users['users'] as $user)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-10 w-10">
                                                            <div
                                                                class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                                                <span class="text-white font-medium">
                                                                    {{ substr($user['name'] ?? 'U', 0, 1) }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">
                                                                {{ $user['name'] ?? 'Unknown' }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $user['email'] ?? 'No email' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span
                                                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ isset($user['created_at']) ? \Carbon\Carbon::parse($user['created_at'])->format('M d, Y') : 'Unknown' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                    <div class="flex space-x-2">
                                                        <a href="{{ route('admin.users.edit', $user['id']) }}"
                                                            class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                                        <form method="POST" action="{{ route('admin.users.delete', $user['id']) }}"
                                                            class="inline" onsubmit="return confirm('Are you sure?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="text-red-600 hover:text-red-900">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if(!empty($users['meta']))
                            <div class="mt-6 flex justify-between items-center">
                                <div class="text-sm text-gray-700">
                                    Showing {{ ($users['meta']['current_page'] - 1) * $users['meta']['per_page'] + 1 }}
                                    to
                                    {{ min($users['meta']['current_page'] * $users['meta']['per_page'], $users['meta']['total']) }}
                                    of {{ $users['meta']['total'] }} results
                                </div>
                                <div class="flex space-x-2">
                                    @if($users['meta']['current_page'] > 1)
                                        <a href="{{ request()->fullUrlWithQuery(['page' => $users['meta']['current_page'] - 1]) }}"
                                            class="px-3 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Previous</a>
                                    @endif
                                    @if($users['meta']['current_page'] < $users['meta']['last_page'])
                                        <a href="{{ request()->fullUrlWithQuery(['page' => $users['meta']['current_page'] + 1]) }}"
                                            class="px-3 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Next</a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-center py-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Users Unavailable</h3>
                            <p class="text-gray-600">{{ $error ?? 'Unable to load users at this time.' }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>