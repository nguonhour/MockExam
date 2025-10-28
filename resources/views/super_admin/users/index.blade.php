<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Management') }}
            </h2>
            <div class="flex items-center space-x-3">
                <button onclick="document.getElementById('bulk-actions').classList.toggle('hidden')"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Bulk Actions
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['total_users'] ?? 0) }}</div>
                    <div class="text-sm text-gray-600">Total Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-green-600">{{ number_format($stats['active_users'] ?? 0) }}
                    </div>
                    <div class="text-sm text-gray-600">Active Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['verified_users'] ?? 0) }}
                    </div>
                    <div class="text-sm text-gray-600">Verified Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-yellow-600">{{ $stats['new_today'] ?? 0 }}</div>
                    <div class="text-sm text-gray-600">New Today</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow-sm rounded-lg mb-6 p-6">
                <form method="GET" action="{{ route('super-admin.users.index') }}"
                    class="grid grid-cols-1 md:grid-cols-6 gap-4">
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
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                            class="w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                            class="w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div class="flex space-x-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Filter
                        </button>
                        <a href="{{ route('super-admin.users.index') }}"
                            class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                            Clear
                        </a>
                    </div>
                </form>
            </div>

            <!-- Bulk Actions (Hidden by default) -->
            <div id="bulk-actions" class="hidden bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <form method="POST" action="{{ route('super-admin.users.bulk-action') }}" id="bulk-form">
                    @csrf
                    <div class="flex items-center space-x-4">
                        <select name="action" required class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Select Action</option>
                            <option value="activate">Activate</option>
                            <option value="deactivate">Deactivate</option>
                            <option value="delete">Delete</option>
                            <option value="change_type">Change Type</option>
                        </select>

                        <select name="user_type" class="rounded-md border-gray-300 shadow-sm" style="display:none;"
                            id="user_type_select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>

                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Apply to Selected
                        </button>

                        <span class="text-sm text-gray-600">
                            <span id="selected-count">0</span> users selected
                        </span>
                    </div>
                </form>
            </div>

            <!-- Users Table -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Users ({{ $users->total() ?? 0 }})
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">
                                    <input type="checkbox" id="select-all" class="rounded border-gray-300">
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    User
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Type
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Registered
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($users as $user)
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                                                                class="user-checkbox rounded border-gray-300">
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <div class="flex items-center">
                                                                <div
                                                                    class="h-10 w-10 bg-gray-300 rounded-full flex items-center justify-center">
                                                                    <span class="text-sm font-medium text-gray-700">
                                                                        {{ substr($user->name ?? '', 0, 2) }}
                                                                    </span>
                                                                </div>
                                                                <div class="ml-4">
                                                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                                                    @if(!empty($user->phone))
                                                                        <div class="text-xs text-gray-400">{{ $user->phone }}</div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            @php $type = $user->user_type ?? ($user->getUserRole() ?? 'user'); @endphp
                                                            <span
                                                                class="px-2 py-1 text-xs font-medium rounded-full
                                                                {{ $type === 'super_admin' ? 'bg-red-100 text-red-800' :
                                ($type === 'admin' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                                                            </span>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <span
                                                                class="px-2 py-1 text-xs font-medium rounded-full
                                                                {{ ($user->is_active ?? false) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                                {{ ($user->is_active ?? false) ? 'Active' : 'Inactive' }}
                                                            </span>
                                                            @if(!empty($user->email_verified_at))
                                                                <span
                                                                    class="ml-1 px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                                                    Verified
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ optional($user->created_at)->format('M d, Y') ?? '—' }}
                                                            <div class="text-xs text-gray-400">
                                                                {{ optional($user->created_at)->diffForHumans() ?? '' }}</div>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                            <a href="{{ route('super-admin.users.edit', $user) }}"
                                                                class="text-blue-600 hover:text-blue-900">Edit</a>

                                                            @if($user->id !== auth()->id())
                                                                <form method="POST" action="{{ route('super-admin.users.toggle-status', $user) }}"
                                                                    class="inline">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900">
                                                                        {{ ($user->is_active ?? false) ? 'Deactivate' : 'Activate' }}
                                                                    </button>
                                                                </form>

                                                                <form method="POST" action="{{ route('super-admin.users.destroy', $user) }}"
                                                                    class="inline" onsubmit="return confirm('Are you sure?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                                                </form>
                                                            @endif
                                                        </td>
                                                    </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for bulk actions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('select-all');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            const selectedCount = document.getElementById('selected-count');
            const bulkForm = document.getElementById('bulk-form');
            const actionSelect = bulkForm ? bulkForm.querySelector('select[name="action"]') : null;
            const userTypeSelect = document.getElementById('user_type_select');

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    userCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateSelectedCount();
                });
            }

            if (userCheckboxes.length) {
                userCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateSelectedCount);
                });
            }

            if (actionSelect) {
                actionSelect.addEventListener('change', function () {
                    if (this.value === 'change_type' && userTypeSelect) {
                        userTypeSelect.style.display = 'block';
                    } else if (userTypeSelect) {
                        userTypeSelect.style.display = 'none';
                    }
                });
            }

            function updateSelectedCount() {
                const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
                if (selectedCount) selectedCount.textContent = checkedBoxes.length;

                // Add hidden inputs for selected user IDs
                if (!bulkForm) return;
                const existingInputs = bulkForm.querySelectorAll('input[name="user_ids[]"]');
                existingInputs.forEach(input => input.remove());

                checkedBoxes.forEach(checkbox => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'user_ids[]';
                    input.value = checkbox.value;
                    bulkForm.appendChild(input);
                });
            }
        });
    </script>
</x-app-layout>
```// filepath: /Users/macbook/Documents/php-learn/project/mock/resources/views/super_admin/users/index.blade.php
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Management') }}
            </h2>
            <div class="flex items-center space-x-3">
                <button onclick="document.getElementById('bulk-actions').classList.toggle('hidden')"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Bulk Actions
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['total_users'] ?? 0) }}</div>
                    <div class="text-sm text-gray-600">Total Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-green-600">{{ number_format($stats['active_users'] ?? 0) }}
                    </div>
                    <div class="text-sm text-gray-600">Active Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['verified_users'] ?? 0) }}
                    </div>
                    <div class="text-sm text-gray-600">Verified Users</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-yellow-600">{{ $stats['new_today'] ?? 0 }}</div>
                    <div class="text-sm text-gray-600">New Today</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow-sm rounded-lg mb-6 p-6">
                <form method="GET" action="{{ route('super-admin.users.index') }}"
                    class="grid grid-cols-1 md:grid-cols-6 gap-4">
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
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                            class="w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                            class="w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div class="flex space-x-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Filter
                        </button>
                        <a href="{{ route('super-admin.users.index') }}"
                            class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                            Clear
                        </a>
                    </div>
                </form>
            </div>

            <!-- Bulk Actions (Hidden by default) -->
            <div id="bulk-actions" class="hidden bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <form method="POST" action="{{ route('super-admin.users.bulk-action') }}" id="bulk-form">
                    @csrf
                    <div class="flex items-center space-x-4">
                        <select name="action" required class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Select Action</option>
                            <option value="activate">Activate</option>
                            <option value="deactivate">Deactivate</option>
                            <option value="delete">Delete</option>
                            <option value="change_type">Change Type</option>
                        </select>

                        <select name="user_type" class="rounded-md border-gray-300 shadow-sm" style="display:none;"
                            id="user_type_select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>

                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Apply to Selected
                        </button>

                        <span class="text-sm text-gray-600">
                            <span id="selected-count">0</span> users selected
                        </span>
                    </div>
                </form>
            </div>

            <!-- Users Table -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Users ({{ $users->total() ?? 0 }})
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">
                                    <input type="checkbox" id="select-all" class="rounded border-gray-300">
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    User
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Type
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Registered
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($users as $user)
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                                                                class="user-checkbox rounded border-gray-300">
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <div class="flex items-center">
                                                                <div
                                                                    class="h-10 w-10 bg-gray-300 rounded-full flex items-center justify-center">
                                                                    <span class="text-sm font-medium text-gray-700">
                                                                        {{ substr($user->name ?? '', 0, 2) }}
                                                                    </span>
                                                                </div>
                                                                <div class="ml-4">
                                                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                                                    @if(!empty($user->phone))
                                                                        <div class="text-xs text-gray-400">{{ $user->phone }}</div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            @php $type = $user->user_type ?? ($user->getUserRole() ?? 'user'); @endphp
                                                            <span
                                                                class="px-2 py-1 text-xs font-medium rounded-full
                                                                {{ $type === 'super_admin' ? 'bg-red-100 text-red-800' :
                                ($type === 'admin' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                                                            </span>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <span
                                                                class="px-2 py-1 text-xs font-medium rounded-full
                                                                {{ ($user->is_active ?? false) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                                {{ ($user->is_active ?? false) ? 'Active' : 'Inactive' }}
                                                            </span>
                                                            @if(!empty($user->email_verified_at))
                                                                <span
                                                                    class="ml-1 px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                                                    Verified
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ optional($user->created_at)->format('M d, Y') ?? '—' }}
                                                            <div class="text-xs text-gray-400">
                                                                {{ optional($user->created_at)->diffForHumans() ?? '' }}</div>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                            <a href="{{ route('super-admin.users.edit', $user) }}"
                                                                class="text-blue-600 hover:text-blue-900">Edit</a>

                                                            @if($user->id !== auth()->id())
                                                                <form method="POST" action="{{ route('super-admin.users.toggle-status', $user) }}"
                                                                    class="inline">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900">
                                                                        {{ ($user->is_active ?? false) ? 'Deactivate' : 'Activate' }}
                                                                    </button>
                                                                </form>

                                                                <form method="POST" action="{{ route('super-admin.users.destroy', $user) }}"
                                                                    class="inline" onsubmit="return confirm('Are you sure?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                                                </form>
                                                            @endif
                                                        </td>
                                                    </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for bulk actions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('select-all');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            const selectedCount = document.getElementById('selected-count');
            const bulkForm = document.getElementById('bulk-form');
            const actionSelect = bulkForm ? bulkForm.querySelector('select[name="action"]') : null;
            const userTypeSelect = document.getElementById('user_type_select');

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    userCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateSelectedCount();
                });
            }

            if (userCheckboxes.length) {
                userCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateSelectedCount);
                });
            }

            if (actionSelect) {
                actionSelect.addEventListener('change', function () {
                    if (this.value === 'change_type' && userTypeSelect) {
                        userTypeSelect.style.display = 'block';
                    } else if (userTypeSelect) {
                        userTypeSelect.style.display = 'none';
                    }
                });
            }

            function updateSelectedCount() {
                const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
                if (selectedCount) selectedCount.textContent = checkedBoxes.length;

                // Add hidden inputs for selected user IDs
                if (!bulkForm) return;
                const existingInputs = bulkForm.querySelectorAll('input[name="user_ids[]"]');
                existingInputs.forEach(input => input.remove());

                checkedBoxes.forEach(checkbox => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'user_ids[]';
                    input.value = checkbox.value;
                    bulkForm.appendChild(input);
                });
            }
        });
    </script>
</x-app-layout>