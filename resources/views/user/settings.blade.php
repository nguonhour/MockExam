<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Account Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($error)
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $error }}
                </div>
            @endif

            @if($api_available && !empty($settings))
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Profile Information -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-medium mb-4">Profile Information</h3>

                            <form method="POST" action="{{ route('user.settings.update') }}">
                                @csrf
                                @method('PUT')
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Name</label>
                                        <input type="text" name="name" value="{{ $settings['profile']['name'] ?? '' }}" 
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" value="{{ $settings['profile']['email'] ?? '' }}" 
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" readonly>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                                        <input type="text" name="phone" value="{{ $settings['profile']['phone'] ?? '' }}" 
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>

                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                        Update Profile
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-medium mb-4">Account Information</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email Verification</label>
                                    <div class="mt-1 flex items-center">
                                        @if(($settings['account']['email_verified'] ?? false))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Verified
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Not Verified
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Two-Factor Authentication</label>
                                    <div class="mt-1 flex items-center">
                                        @if(($settings['account']['two_factor_enabled'] ?? false))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Enabled
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Disabled
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Account Created</label>
                                    <p class="mt-1 text-sm text-gray-600">{{ $settings['account']['account_created'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Privacy Settings -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-medium mb-4">Privacy Settings</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Profile Visibility</label>
                                    <select class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        <option value="public" {{ ($settings['privacy']['profile_visibility'] ?? 'public') === 'public' ? 'selected' : '' }}>Public</option>
                                        <option value="private" {{ ($settings['privacy']['profile_visibility'] ?? 'public') === 'private' ? 'selected' : '' }}>Private</option>
                                    </select>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ ($settings['privacy']['email_notifications'] ?? true) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Email Notifications</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ ($settings['privacy']['sms_notifications'] ?? false) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">SMS Notifications</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-medium mb-4">Quick Actions</h3>
                            
                            <div class="space-y-4">
                                <a href="{{ route('profile.edit') }}" 
                                   class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Edit Profile
                                </a>

                                <a href="{{ route('user.preferences') }}" 
                                   class="inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded ml-2">
                                    Preferences
                                </a>

                                <div class="mt-4">
                                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Reset Password
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-center py-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Settings Unavailable</h3>
                            <p class="text-gray-600">{{ $error ?? 'Unable to load settings at this time.' }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>