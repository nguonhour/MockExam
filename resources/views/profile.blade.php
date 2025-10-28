<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-6 text-gray-900">
                {{-- Profile Header with Avatar --}}
                <div class="flex items-center space-x-6 mb-8">
                    {{-- Display avatar from user_profiles --}}
                    @if($userProfile->avatar)
                        <img src="{{ asset('storage/' . $userProfile->avatar) }}" alt="Avatar"
                            class="w-32 h-32 rounded-full object-cover border-4 border-gray-300">
                    @else
                        <div class="w-32 h-32 bg-gray-300 rounded-full flex items-center justify-center">
                            <span class="text-gray-500 text-lg">No Image</span>
                        </div>
                    @endif

                    <div>
                        <h1 class="text-3xl font-bold">{{ $userProfile->first_name }} {{ $userProfile->last_name }}</h1>
                        <p class="text-gray-600">{{ auth()->user()->email }}</p>
                        <p class="text-gray-500">{{ $userProfile->gender ?? 'Not specified' }}</p>
                    </div>
                </div>

                {{-- Display all profile images --}}
                @if($imageProfiles && $imageProfiles->count() > 0)
                    <div class="mt-8">
                        <h3 class="text-xl font-semibold mb-4">Profile Gallery</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            @foreach($imageProfiles as $image)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->image_name }}"
                                        class="w-24 h-24 object-cover rounded-lg border hover:shadow-lg transition-shadow">
                                    <div
                                        class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center">
                                        <span class="text-white text-xs text-center">{{ $image->image_name }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>