<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight max-[1023px]:ml-16">
                {{ __('User Management') }}
            </h2>
            <a href="{{ route('super-admin.users.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Add New User
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Manage all system users</h1>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if(isset($error))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $error }}
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['total_users'] ?? 0) }}</div>
                    <div class="text-gray-600">Total Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-green-600">{{ number_format($stats['active_users'] ?? 0) }}
                    </div>
                    <div class="text-gray-600">Active Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['verified_users'] ?? 0) }}
                    </div>
                    <div class="text-gray-600">Verified Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['new_today'] ?? 0) }}</div>
                    <div class="text-gray-600">New Today</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('super-admin.users.index') }}"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..."
                            class="w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <select name="user_type" class="w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">All Types</option>
                            <option value="user" {{ request('user_type') == 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ request('user_type') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="super_admin" {{ request('user_type') == 'super_admin' ? 'selected' : '' }}>
                                Super Admin</option>
                        </select>
                    </div>

                    <div>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Users Table -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($users->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        User
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Role
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Joined
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($users as $user)
                                                    <tr>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <div class="flex items-center">
                                                                <div class="flex-shrink-0 h-10 w-10">
                                                                    <div
                                                                        class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                                        <span class="text-sm font-medium text-gray-700">
                                                                            {{ substr($user->name, 0, 2) }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <div class="ml-4">
                                                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <span
                                                                class="px-2 py-1 text-xs font-medium rounded-full
                                                                        {{ $user->user_type === 'super_admin' ? 'bg-red-100 text-red-800' :
                                    ($user->user_type === 'admin' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                                {{ ucfirst(str_replace('_', ' ', $user->user_type)) }}
                                                            </span>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            @if(Schema::hasColumn('users', 'is_active'))
                                                                <span
                                                                    class="px-2 py-1 text-xs font-medium rounded-full
                                                                                {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                                                </span>
                                                            @else
                                                                <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">
                                                                    Unknown
                                                                </span>
                                                            @endif
                                                            @if($user->email_verified_at)
                                                                <span
                                                                    class="ml-1 px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                                                    Verified
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ $user->created_at ? $user->created_at->format('M j, Y') : 'N/A' }}
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                            <div class="flex space-x-2">
                                                                @if(Schema::hasColumn('users', 'is_active') && (!$user->isSuperAdmin() || $user->id !== auth()->id()))
                                                                    <form method="POST"
                                                                        action="{{ route('super-admin.users.toggle-status', $user) }}"
                                                                        class="inline">
                                                                        @csrf
                                                                        @method('PATCH')
                                                                        <button type="submit" class="text-indigo-600 hover:text-indigo-900"
                                                                            onclick="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this user?')">
                                                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                                                        </button>
                                                                    </form>
                                                                @endif

                                                                @if($user->id !== auth()->id())
                                                                    <a href="{{ route('super-admin.users.edit', $user) }}"
                                                                        class="text-yellow-600 hover:text-yellow-900">
                                                                        Edit
                                                                    </a>

                                                                    <form method="POST" action="{{ route('super-admin.users.delete', $user) }}"
                                                                        onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')"
                                                                        class="inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                                                            Delete
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $users->links() }}
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <div class="text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                                </path>
                            </svg>
                            <p class="text-lg font-medium">No users found</p>
                            <p class="text-sm">Try adjusting your search criteria or add some users.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>