{{-- filepath: /Users/macbook/Documents/php-learn/project/mock/resources/views/user/preferences.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Preferences') }}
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

            @if($api_available && !empty($preferences))
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Display Preferences -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-medium mb-4">Display Settings</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Theme</label>
                                    <select class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        <option value="light" {{ $preferences['display']['theme'] === 'light' ? 'selected' : '' }}>Light</option>
                                        <option value="dark" {{ $preferences['display']['theme'] === 'dark' ? 'selected' : '' }}>Dark</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Language</label>
                                    <select class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        <option value="en" {{ $preferences['display']['language'] === 'en' ? 'selected' : '' }}>English</option>
                                        <option value="es" {{ $preferences['display']['language'] === 'es' ? 'selected' : '' }}>Spanish</option>
                                        <option value="fr" {{ $preferences['display']['language'] === 'fr' ? 'selected' : '' }}>French</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Timezone</label>
                                    <input type="text" value="{{ $preferences['display']['timezone'] }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notification Preferences -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-medium mb-4">Notifications</h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['notifications']['email_updates'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Email Updates</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['notifications']['push_notifications'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Push Notifications</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['notifications']['weekly_digest'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Weekly Digest</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['notifications']['marketing_emails'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Marketing Emails</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Privacy Settings -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-medium mb-4">Privacy</h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['privacy']['show_online_status'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Show Online Status</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['privacy']['allow_contact'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Allow Others to Contact Me</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['privacy']['data_sharing'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Data Sharing for Analytics</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Accessibility -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-medium mb-4">Accessibility</h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['accessibility']['large_text'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Large Text</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['accessibility']['high_contrast'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">High Contrast</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" {{ $preferences['accessibility']['reduce_animations'] ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <label class="ml-2 text-sm text-gray-700">Reduce Animations</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Save Preferences
                    </button>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-center py-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Preferences Unavailable</h3>
                            <p class="text-gray-600">{{ $error ?? 'Unable to load preferences at this time.' }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>