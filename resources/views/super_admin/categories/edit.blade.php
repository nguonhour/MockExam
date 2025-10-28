<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Category: ') . $category->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('super-admin.categories.show', $category) }}" 
                   class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    View
                </a>
                <a href="{{ route('super-admin.categories.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Categories
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">
                                        There were some errors with your submission:
                                    </h3>
                                    <div class="mt-2">
                                        <ul class="list-disc list-inside text-sm text-red-700">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('super-admin.categories.update', $category) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Category Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Category Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $category->name) }}"
                                   required
                                   maxlength="255"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-300 @enderror"
                                   placeholder="Enter category name">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4" 
                                      maxlength="1000"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-300 @enderror"
                                      placeholder="Describe what this category covers...">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                <span id="descriptionCount">{{ strlen(old('description', $category->description ?? '')) }}</span>/1000 characters
                            </p>
                        </div>

                        <!-- Color Picker -->
                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                                Category Color
                            </label>
                            <div class="flex items-center space-x-4">
                                <input type="color" 
                                       id="color" 
                                       name="color" 
                                       value="{{ old('color', $category->color ?? '#3B82F6') }}"
                                       class="h-10 w-20 border border-gray-300 rounded-md cursor-pointer @error('color') border-red-300 @enderror">
                                <div class="flex-1">
                                    <input type="text" 
                                           id="colorText" 
                                           value="{{ old('color', $category->color ?? '#3B82F6') }}"
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           readonly>
                                </div>
                                <div class="flex space-x-2">
                                    <button type="button" onclick="setColor('#3B82F6')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #3B82F6;" title="Blue"></button>
                                    <button type="button" onclick="setColor('#10B981')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #10B981;" title="Green"></button>
                                    <button type="button" onclick="setColor('#F59E0B')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #F59E0B;" title="Yellow"></button>
                                    <button type="button" onclick="setColor('#EF4444')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #EF4444;" title="Red"></button>
                                    <button type="button" onclick="setColor('#8B5CF6')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #8B5CF6;" title="Purple"></button>
                                </div>
                            </div>
                            @error('color')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Icon -->
                        <div>
                            <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                                Icon Name (Optional)
                            </label>
                            <input type="text" 
                                   id="icon" 
                                   name="icon" 
                                   value="{{ old('icon', $category->icon) }}"
                                   maxlength="50"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('icon') border-red-300 @enderror"
                                   placeholder="e.g., calculator, book, beaker, code">
                            @error('icon')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status
                            </label>
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1"
                                       {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                    Active (Users can see and use this category)
                                </label>
                            </div>
                        </div>

                        <!-- Category Info -->
                        <div class="border-t pt-6">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Category Information</h4>
                            <div class="bg-gray-50 p-4 rounded-lg space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Created:</span>
                                    <span class="text-gray-900">{{ $category->created_at->format('M d, Y \a\t H:i') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Last Updated:</span>
                                    <span class="text-gray-900">{{ $category->updated_at->format('M d, Y \a\t H:i') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Slug:</span>
                                    <span class="text-gray-900 font-mono">{{ $category->slug }}</span>
                                </div>
                                @if($category->creator)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Created by:</span>
                                        <span class="text-gray-900">{{ $category->creator->name }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="border-t pt-6">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Preview</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div id="previewColor" class="w-4 h-4 rounded-full" style="background-color: {{ old('color', $category->color ?? '#3B82F6') }}"></div>
                                    <span id="previewName" class="font-medium text-gray-900">
                                        {{ old('name', $category->name) }}
                                    </span>
                                    <span id="previewStatus" class="px-2 py-1 text-xs font-medium {{ old('is_active', $category->is_active) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-full">
                                        {{ old('is_active', $category->is_active) ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                <p id="previewDescription" class="text-sm text-gray-600">
                                    {{ old('description', $category->description) ?: 'No description provided...' }}
                                </p>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4 border-t pt-6">
                            <a href="{{ route('super-admin.categories.show', $category) }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-6 rounded focus:outline-none focus:ring-2 focus:ring-gray-500">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:ring-2 focus:ring-green-500">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Same JavaScript as create form
        const descriptionTextarea = document.getElementById('description');
        const descriptionCount = document.getElementById('descriptionCount');
        
        descriptionTextarea.addEventListener('input', function() {
            const count = this.value.length;
            descriptionCount.textContent = count;
            
            if (count > 1000) {
                descriptionCount.classList.add('text-red-500');
            } else {
                descriptionCount.classList.remove('text-red-500');
            }
        });

        // Color picker functionality
        const colorPicker = document.getElementById('color');
        const colorText = document.getElementById('colorText');
        const previewColor = document.getElementById('previewColor');

        colorPicker.addEventListener('change', function() {
            const color = this.value;
            colorText.value = color;
            previewColor.style.backgroundColor = color;
        });

        function setColor(color) {
            colorPicker.value = color;
            colorText.value = color;
            previewColor.style.backgroundColor = color;
        }

        // Live preview functionality
        const nameInput = document.getElementById('name');
        const previewName = document.getElementById('previewName');
        const previewDescription = document.getElementById('previewDescription');
        const previewStatus = document.getElementById('previewStatus');
        const statusCheckbox = document.getElementById('is_active');

        nameInput.addEventListener('input', function() {
            previewName.textContent = this.value || 'Category Name';
        });

        descriptionTextarea.addEventListener('input', function() {
            previewDescription.textContent = this.value || 'No description provided...';
        });

        statusCheckbox.addEventListener('change', function() {
            if (this.checked) {
                previewStatus.textContent = 'Active';
                previewStatus.className = 'px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full';
            } else {
                previewStatus.textContent = 'Inactive';
                previewStatus.className = 'px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full';
            }
        });
    </script>
</x-app-layout>