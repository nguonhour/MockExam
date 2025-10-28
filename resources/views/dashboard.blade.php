<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="bg-blue-100 border border-blue-300 p-6 rounded-lg mb-6">
                        <h3 class="text-xl font-bold text-blue-800 mb-4">User Portal</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="/profile" class="bg-blue-600 text-white p-4 rounded hover:bg-blue-700 transition">
                                <h4 class="font-semibold">My Profile</h4>
                                <p class="text-sm">Update your profile information</p>
                            </a>
                            <a href="/user/settings"
                                class="bg-blue-600 text-white p-4 rounded hover:bg-blue-700 transition">
                                <h4 class="font-semibold">Settings</h4>
                                <p class="text-sm">Manage your account settings</p>
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 mb-6">
                        @if(auth()->user()->profile && auth()->user()->profile->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->profile->avatar) }}" alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover border-2 border-gray-300">
                        @else
                            <div class="w-20 h-20 bg-gray-300 rounded-full flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif

                        <div>
                            <h3 class="text-lg font-semibold">Welcome, {{ auth()->user()->name }}!</h3>
                            <p class="text-gray-600">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    {{-- Display all profile images --}}
                    @if(auth()->user()->profile && auth()->user()->profile->images)
                        <div class="mt-6">
                            <h4 class="text-md font-semibold mb-3">Your Profile Images:</h4>
                            <div class="grid grid-cols-4 gap-4">
                                @foreach(auth()->user()->profile->images as $image)
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->image_name }}"
                                        class="w-24 h-24 object-cover rounded-lg border">
                                @endforeach
                            </div>
                        </div>
                    @endif
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>