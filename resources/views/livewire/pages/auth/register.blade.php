<?php

use App\Models\User;
use App\Models\userProfiles;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    use WithFileUploads;

    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $society = '';
    public string $dob = '';
    public string $gender = '';
    public string $address = '';
    public string $street = '';
    public string $city = '';
    public string $state = '';
    public string $postal_code = '';
    public string $country = '';
    public $imageProfiles = [];


    public function updatedImageProfiles()
    {
        \Log::info('=== File Upload Detected ===');
        \Log::info('Updated imageProfiles count: ' . (is_array($this->imageProfiles) ? count($this->imageProfiles) : 'not array'));

        if (is_array($this->imageProfiles)) {
            foreach ($this->imageProfiles as $index => $file) {
                \Log::info("Uploaded file {$index}: " . (is_object($file) ? get_class($file) : gettype($file)));
                if (is_object($file) && method_exists($file, 'getClientOriginalName')) {
                    \Log::info("  Name: " . $file->getClientOriginalName());
                    \Log::info("  Size: " . $file->getSize());
                }
            }
        }
    }
    public function register(): void
    {
        // Add debugging at the start
        \Log::info('=== Registration Debug Start ===');
        \Log::info('imageProfiles type: ' . gettype($this->imageProfiles));
        \Log::info('imageProfiles value: ' . json_encode($this->imageProfiles));
        \Log::info('imageProfiles count: ' . (is_array($this->imageProfiles) ? count($this->imageProfiles) : 'not array'));

        if (is_array($this->imageProfiles)) {
            foreach ($this->imageProfiles as $index => $file) {
                \Log::info("File {$index}: " . (is_object($file) ? get_class($file) : gettype($file)));
            }
        }

        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'society' => ['nullable', 'string', 'max:255'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female,other'],
            'address' => ['nullable', 'string', 'max:500'],
            'street' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:255'],
            'imageProfiles' => ['nullable', 'array'], // Change this line
            'imageProfiles.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'], // 10MB limit

        ]);
        \Log::info('Validation passed. Validated imageProfiles: ' . json_encode($validated['imageProfiles'] ?? 'not set'));

        DB::transaction(function () use ($validated) {
            $userType = 'user'; // Default user type
            $email = $validated['email'];

            if (str_ends_with($email, '@superadmin.edu.itc')) {
                $userType = 'superAdmin';
            } elseif (str_ends_with($email, '@admin.edu.itc')) {
                $userType = 'admin';
            }
            // Step 1: Create User in users table
            $user = User::create([
                'name' => $this->first_name . ' ' . $this->last_name,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'user_type' => $userType, // Default user type
            ]);

            // Step 2: Create User Profile in user_profiles table (ONLY fields that exist)
            $userProfile = userProfiles::create([
                'user_id' => $user->id,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'dob' => $validated['dob'],
                'gender' => $validated['gender'],
                // Note: society and address fields don't exist in user_profiles table
            ]);

            // Step 3: Create address record in user_addresses table (if address provided)
            if (!empty($validated['address']) || !empty($validated['society'])) {
                DB::table('user_addresses')->insert([
                    'user_id' => $user->id,
                    'address_line1' => $validated['street'] ?? $validated['society'] ?? 'N/A',
                    'address_line2' => $validated['address'] ?? null,
                    'city' => $validated['city'] ?? 'Unknown', // You may want to add city field to form
                    'state' => $validated['state'] ?? 'Unknown', // You may want to add state field to form
                    'postal_code' => $validated['postal_code'] ?? '00000', // You may want to add postal_code field to form
                    'country' => $validated['country'] ?? 'Unknown', // You may want to add country field to form
                    'is_primary' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Step 4: Create authentication provider record (email login)
            DB::table('authentication_providers')->insert([
                'user_id' => $user->id,
                'provider_name' => 'email',
                'provider_id' => $validated['email'],
                'identifier' => $validated['email'],
                'is_primary' => true,
                'verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Step 4: Process uploaded images - Updated logic
            \Log::info('=== Image Processing Start ===');
            \Log::info('this->imageProfiles: ' . json_encode($this->imageProfiles));
            \Log::info('validated imageProfiles: ' . json_encode($validated['imageProfiles'] ?? 'not in validated'));

            // Use validated data instead of direct property
            $imagesToProcess = $validated['imageProfiles'] ?? $this->imageProfiles ?? [];


            if (!empty($imagesToProcess) && is_array($imagesToProcess)) { // && count($this->imageProfiles) > 0
                \Log::info('Processing ' . count($imagesToProcess) . ' images for user' . $user->id);

                foreach ($imagesToProcess as $index => $image) {
                    try {
                        \Log::info("Processing image {$index}: " . get_class($image));
                        if (!$image || !method_exists($image, 'store')) {
                            \Log::error('Invalid image object at index ' . $index . ' for user: ' . $user->id);
                            continue;
                        }

                        \Log::info("Processing image " . ($index + 1) . ": " . $image->getClientOriginalName());

                        // Get original filename and size
                        $originalName = $image->getClientOriginalName();
                        $extension = $image->getClientOriginalExtension();
                        $uniqueName = $user->id . '_' . time() . '_' . $index . '.' . $extension;
                        $path = $image->storeAs('image_profiles', $uniqueName, 'public');

                        if (!$path) {
                            \Log::error('Failed to store image ' . $originalName);
                            continue;
                        }
                        \Log::info('Image stored at path: ' . $path);

                        $fullPath = storage_path('app/public/' . $path);

                        if (!file_exists($fullPath)) {
                            \Log::error('Stored image not found at path: ' . $fullPath);
                            continue;
                        }

                        //Get file information
                        $fileSize = $image->getSize();
                        $mimeType = $image->getClientMimeType();

                        // Save to image_profiles table
                        $imageRecord = DB::table('image_profiles')->insertGetId([
                            'user_profile_id' => $userProfile->id,
                            'image_name' => $originalName,
                            'image_path' => $path,
                            'image_type' => 'profile',
                            'image_size' => $fileSize,
                            'mime_type' => $mimeType,
                            'is_primary' => $index === 0, // First image as primary
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        \Log::info('Database record created with ID: ' . $imageRecord);

                        // Set first image as avatar - store the path, not full URL
                        if ($index === 0) {
                            $userProfile->update(['avatar' => $path]);
                            \Log::info('Avatar updated for user profile: ' . $userProfile->id);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Image upload failed for index ' . $index . ': ' . $e->getMessage());
                        \Log::error('Stack trace: ' . $e->getTraceAsString());
                        // Don't break registration, just log the error
                    }
                }
            } else {
                \Log::info('No images provided during registration for user: ' . $user->id);
                \Log::info('imagesToProcess type: ' . gettype($imagesToProcess));
                \Log::info('imagesToProcess value: ' . json_encode($imagesToProcess));
            }
            // Step 6: Fire registered event and login user
            event(new Registered($user));
            Auth::login($user);
        });

        session()->flash('success', 'Registration completed successfully!');
        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
    public function debugFileUpload()
    {
        \Log::info('=== File Upload Debug ===');
        \Log::info('imageProfiles type: ' . gettype($this->imageProfiles));
        \Log::info('imageProfiles count: ' . (is_array($this->imageProfiles) ? count($this->imageProfiles) : 'not array'));

        if (is_array($this->imageProfiles)) {
            foreach ($this->imageProfiles as $index => $file) {
                \Log::info("File {$index}: " . get_class($file));
                if (method_exists($file, 'getClientOriginalName')) {
                    \Log::info("  Name: " . $file->getClientOriginalName());
                    \Log::info("  Size: " . $file->getSize());
                    \Log::info("  MIME: " . $file->getClientMimeType());
                }
            }
        }

        // Check storage permissions
        $storagePath = storage_path('app/public/image_profiles');
        \Log::info('Storage path: ' . $storagePath);
        \Log::info('Directory exists: ' . (file_exists($storagePath) ? 'yes' : 'no'));
        \Log::info('Directory writable: ' . (is_writable(storage_path('app/public')) ? 'yes' : 'no'));
    }

    private function ensureStorageDirectoryExists()
    {
        $directory = storage_path('app/public/image_profiles');
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
            \Log::info('Created directory: ' . $directory);
        }
        return $directory;
    }

    public function getImageUrl($imagePath)
    {
        if (empty($imagePath)) {
            return null;
        }

        // If it's already a full URL, return as is
        if (str_starts_with($imagePath, 'http')) {
            return $imagePath;
        }

        // If it starts with image_profiles/, prepend storage/
        if (str_starts_with($imagePath, 'image_profiles/')) {
            return asset('storage/' . $imagePath);
        }

        // If it's just a filename, assume it's in image_profiles directory
        return asset('storage/image_profiles/' . $imagePath);
    }

    public function removeImage($index)
    {
        \Log::info("Removing image at index: {$index}");

        if (is_array($this->imageProfiles) && isset($this->imageProfiles[$index])) {
            // Remove the image at the specified index
            unset($this->imageProfiles[$index]);
            // Reindex the array
            $this->imageProfiles = array_values($this->imageProfiles);

            \Log::info("Image removed. Remaining count: " . count($this->imageProfiles));
        }
    }


};
?>
<section {{-- bg-gray-600
    https://substackcdn.com/image/fetch/$s_!jFUB!,f_auto,q_auto:good,fl_progressive:steep/https%3A%2F%2Fsubstack-post-media.s3.amazonaws.com%2Fpublic%2Fimages%2Ff3fce12d-99ae-4dec-a1af-fd2db92c6d7e_1792x1024.jpeg
    --}}
    class="bg-center bg-no-repeat bg-gray-500 bg-blend-multiply bg-[length:100%] bg-[url('https://img.pikbest.com/ai/illus_our/20230424/ca09e688b14a2f1f7626baab129620fd.jpg!sw800')]">
    <div class="py-3 lg:py-3 flex justify-end w-full h-full">
        <div class="w-full max-w-4xl mx-auto bg-white p-6 rounded-2xl shadow-md px-4">
            <div class="flex justify-center items-center">
                <x-application-logo class="h-24" />
            </div>


            {{-- Header --}}
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-semibold">Create your account</h1>
                <p class="text-sm text-gray-500 mt-1">Join us in a few easy steps</p>
            </div>
            {{-- Social sign up --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <button type="button"
                    class="w-full inline-flex items-center justify-center gap-2 border rounded-xl px-4 py-2 text-sm hover:bg-gray-50">
                    {{-- Google icon --}}
                    <svg class="w-4 h-4" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <path fill="#FFC107"
                            d="M43.6 20.5H42V20H24v8h11.3A12 12 0 0112 24 12 12 0 0124 12c3.06 0 5.85 1.16 7.98 3.05l5.66-5.66C34 5.24 29.27 3 24 3 12.96 3 4 11.96 4 23s8.96 20 20 20 20-8.96 20-20c0-1.29-.13-2.55-.4-3.75z" />
                        <path fill="#FF3D00"
                            d="M6.3 14.7l6.57 4.82A12 12 0 0124 12c3.06 0 5.85 1.16 7.98 3.05l5.66-5.66C34 5.24 29.27 3 24 3 16.44 3 9.9 7.25 6.3 14.7z" />
                        <path fill="#4CAF50"
                            d="M24 43c5.16 0 9.86-1.97 13.4-5.2l-6.19-5.24A12 12 0 0112 24H4c0 11.04 8.96 19 20 19z" />
                        <path fill="#1976D2"
                            d="M43.6 20.5H42V20H24v8h11.3a12.03 12.03 0 01-4.5 5.56l6.19 5.24C39.25 36.57 44 31.33 44 24c0-1.29-.13-2.55-.4-3.75z" />
                    </svg>
                    <a href="/auth/google">
                        Sign up with Google
                    </a>
                </button>

                <button type="button"
                    class="w-full inline-flex items-center justify-center gap-2 border rounded-xl px-4 py-2 text-sm hover:bg-gray-50">
                    {{-- GitHub icon --}}
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12 .5a12 12 0 00-3.79 23.4c.6.11.82-.26.82-.58v-2.03c-3.34.73-4.04-1.61-4.04-1.61-.55-1.4-1.35-1.77-1.35-1.77-1.1-.76.08-.74.08-.74 1.22.09 1.86 1.25 1.86 1.25 1.08 1.85 2.83 1.32 3.52 1.01.11-.79.42-1.32.77-1.62-2.66-.3-5.46-1.33-5.46-5.9 0-1.3.46-2.36 1.22-3.19-.12-.3-.53-1.52.12-3.17 0 0 1-.32 3.3 1.22a11.5 11.5 0 016 0c2.3-1.54 3.29-1.22 3.29-1.22.65 1.65.24 2.87.12 3.17.76.83 1.22 1.9 1.22 3.19 0 4.58-2.8 5.6-5.47 5.9.43.37.81 1.1.81 2.22v3.29c0 .32.22.7.83.58A12 12 0 0012 .5z" />
                    </svg>
                    <a href="/auth/github">
                        Sign up with GitHub
                    </a>
                </button>

                <button type="button"
                    class="w-full inline-flex items-center justify-center gap-2 border rounded-xl px-4 py-2 text-sm hover:bg-gray-50">
                    {{-- Phone icon --}}
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M2 3a1 1 0 011-1h2.5a1 1 0 011 .8l.5 2.5a1 1 0 01-.3.9l-1.2 1.2a12.3 12.3 0 005.6 5.6l1.2-1.2a1 1 0 01.9-.3l2.5.5a1 1 0 01.8 1V17a1 1 0 01-1 1H15c-7.2 0-13-5.8-13-13V3z"
                            clip-rule="evenodd" />
                    </svg>
                    <a href="{{ route('phone.register') }}">
                        Sign up with Phone
                    </a>
                </button>

            </div>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-white px-3 text-xs text-gray-500">or continue with email</span>
                </div>
            </div>
            <form wire:submit="register" class="space-y-2" enctype="multipart/form-data">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {{-- First Name --}}
                    <div>
                        <x-input-label for="first_name" :value="__('First Name')" />
                        <x-text-input wire:model="first_name" id="first_name" type="text"
                            placeholder="Enter your first name" class="block w-full" required />
                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                    </div>

                    {{-- Last Name --}}
                    <div>
                        <x-input-label for="last_name" :value="__('Last Name')" />
                        <x-text-input wire:model="last_name" id="last_name" type="text"
                            placeholder="Enter your last name" class="block w-full" required />
                        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {{-- Email --}}
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input wire:model="email" id="email" type="email" placeholder="Enter your email"
                            class="block w-full" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input wire:model="password" id="password" type="password"
                            placeholder="Enter your password" class="block w-full" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {{-- Confirm Password --}}
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input wire:model="password_confirmation" placeholder="Confirm your password"
                            id="password_confirmation" type="password" class="block w-full" required />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    {{-- Date of Birth --}}
                    <div>
                        <x-input-label for="dob" :value="__('Date of Birth')" />
                        <x-text-input wire:model="dob" id="dob" type="date" class="block w-full" />
                        <x-input-error :messages="$errors->get('dob')" class="mt-2" />
                    </div>

                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    {{-- Gender --}}
                    <div>
                        <x-input-label :value="__('Gender')" />
                        <select wire:model="gender"
                            class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-indigo-500">
                            <option value="">-- Select --</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                    </div>

                    {{-- Country --}}
                    <div class="md:col-span-1">
                        <x-input-label for="country" :value="__('Country')" />
                        <x-text-input wire:model="country" id="country" placeholder="Enter your country" type="text"
                            class="block w-full" />
                        <x-input-error :messages="$errors->get('country')" class="mt-2" />
                    </div>
                </div>
                {{-- Address --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- State --}}
                    <div>
                        <x-input-label for="state" :value="__('State')" />
                        <x-text-input wire:model="state" id="state" placeholder="Enter your state or optional"
                            type="text" class="block w-full" />
                        <x-input-error :messages="$errors->get('state')" class="mt-2" />
                    </div>

                    {{-- City --}}
                    <div>
                        <x-input-label for="city" :value="__('City')" />
                        <x-text-input wire:model="city" id="city" placeholder="Enter your city or optional" type="text"
                            class="block w-full" />
                        <x-input-error :messages="$errors->get('city')" class="mt-2" />
                    </div>

                    {{-- Society --}}
                    <div>
                        <x-input-label for="society" :value="__('Society')" />
                        <x-text-input wire:model="society" id="society" type="text" class="block w-full"
                            placeholder="Enter your society or optional" />
                        <x-input-error :messages="$errors->get('society')" class="mt-2" />
                    </div>
                    {{-- Street --}}
                    <div>
                        <x-input-label for="street" :value="__('Street')" />
                        <x-text-input wire:model="street" id="street" type="text" class="block w-full"
                            placeholder="Enter your street or optional" />
                        <x-input-error :messages="$errors->get('street')" class="mt-2" />
                    </div>

                    {{-- Postal Code --}}
                    <div class="md:col-span-2">
                        <x-input-label for="postal_code" :value="__('Postal Code')" />
                        <x-text-input wire:model="postal_code" id="postal_code" type="text" class="block w-full"
                            placeholder="Enter your postal code or optional" />
                        <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                    </div>
                </div>


                {{-- <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Profile Images (Optional)</label>

                    <div x-data="{
                        previews: [],
                        previewFiles(event) {
                            const files = Array.from(event.target.files);
                            console.log('Files selected:', files.length);
                            this.previews = files.map(file => ({
                                name: file.name,
                                preview: URL.createObjectURL(file),
                                size: file.size
                            }));
                        },
                        removeFile(index) {
                            console.log('Removing file at index:', index);
                            this.previews.splice(index, 1);

                            // rebuild file list for input
                            const input = document.getElementById('imageInput');
                            const dt = new DataTransfer();

                            this.previews.forEach(preview => {
                                const originalFile = Array.from(input.files).find(f => f.name === preview.name);
                                if (originalFile) {
                                    dt.items.add(originalFile)
                                };
                            });
                            input.files = dt.files;
                            console.log('Updated file count:', input.files.length);

                            // Trigger Livewire update
                            input.dispatchEvent(new Event('input', { bubbles: true }));
                        }
                    }">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4">
                            <input id="imageInput" type="file" multiple
                                accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                wire:model.live="imageProfiles" x-on:change="previewFiles($event)"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="mt-2 text-sm text-gray-600">Click to upload or drag and drop</p>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB each</p>
                        </div>

                        <div wire:loading wire:target="imageProfiles" class="mt-2">
                            <div class="text-sm text-blue-600">Uploading images...</div>
                        </div>

                        <div class="mt-3 grid grid-cols-4 gap-2" x-show="previews.length > 0">
                            <template x-for="(file, index) in previews" :key="index">
                                <div class="relative group">
                                    <img :src="file.preview" class="w-20 h-20 object-cover rounded border">
                                    <button type="button"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 text-xs opacity-0 group-hover:opacity-100 transition-opacity"
                                        x-on:click="removeFile(index)">
                                        ✕
                                    </button>
                                    <div class="text-xs text-gray-500 mt-1 truncate" x-text="file.name"></div>
                                </div>
                            </template>
                        </div>
                    </div>

                    @error('imageProfiles')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @error('imageProfiles.*')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div> --}}

                {{-- filepath:
                /Users/macbook/Documents/php-learn/project/mock/resources/views/livewire/pages/auth/register.blade.php
                --}}
                {{-- ...existing code... --}}
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Profile Images (Optional)</label>

                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4">
                        <input id="imageInput" type="file" multiple
                            accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" wire:model="imageProfiles"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-2 text-sm text-gray-600">Click to upload or drag and drop</p>
                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB each</p>
                    </div>

                    {{-- Show upload progress --}}
                    <div wire:loading wire:target="imageProfiles" class="mt-2">
                        <div class="flex items-center space-x-2">
                            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                            <span class="text-sm text-blue-600">Uploading images...</span>
                        </div>
                    </div>

                    {{-- Show uploaded files --}}
                    @if (!empty($imageProfiles))
                        <div class="mt-3">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Uploaded Images:</h4>
                            <div class="grid grid-cols-4 gap-2">
                                @foreach($imageProfiles as $index => $image)
                                    @if($image)
                                        <div class="relative group">
                                            <div class="w-20 h-20 bg-gray-100 rounded border flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <button type="button" wire:click="removeImage({{ $index }})"
                                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                                                ✕
                                            </button>
                                            <div class="text-xs text-gray-500 mt-1 truncate">
                                                @if(is_object($image) && method_exists($image, 'getClientOriginalName'))
                                                    {{ $image->getClientOriginalName() }}
                                                @else
                                                    Image {{ $index + 1 }}
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @error('imageProfiles')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @error('imageProfiles.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                {{-- ...existing code... --}}


                {{-- Actions --}}
                <div class="flex items-center justify-between mt-4">
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">
                        {{ __('Already registered?') }}
                    </a>

                    <x-primary-button>
                        {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</section>