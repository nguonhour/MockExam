{{-- filepath: resources/views/super_admin/questions/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create New Question') }}
            </h2>
            <a href="{{ route('super-admin.questions.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Questions
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">There were some errors:</h3>
                            <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('super-admin.questions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Step 1: University Selection -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-blue-900 mb-4">Step 1: Select University</h3>
                            <div>
                                <label for="university_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    University <span class="text-red-500">*</span>
                                </label>
                                <select id="university_id" 
                                        name="university_id" 
                                        required 
                                        onchange="loadSubjects(this.value)"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('university_id') border-red-300 @enderror">
                                    <option value="">Select a University</option>
                                    @foreach($universities as $university)
                                        <option value="{{ $university->id }}" {{ old('university_id') == $university->id ? 'selected' : '' }}>
                                            {{ $university->name }} ({{ $university->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('university_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Step 2: Subject Selection -->
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-green-900 mb-4">Step 2: Select Subject</h3>
                            <div>
                                <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Subject <span class="text-red-500">*</span>
                                </label>
                                <select id="subject_id" 
                                        name="subject_id" 
                                        required 
                                        disabled
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('subject_id') border-red-300 @enderror">
                                    <option value="">First select a University</option>
                                </select>
                                @error('subject_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Step 3: Question Details -->
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-purple-900 mb-4">Step 3: Question Details</h3>
                            
                            <!-- Question Text -->
                            <div class="mb-4">
                                <label for="question_text" class="block text-sm font-medium text-gray-700 mb-2">
                                    Question Text <span class="text-red-500">*</span>
                                </label>
                                <textarea id="question_text" 
                                          name="question_text" 
                                          rows="4" 
                                          required
                                          class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('question_text') border-red-300 @enderror"
                                          placeholder="Enter your question here...">{{ old('question_text') }}</textarea>
                                @error('question_text')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Question Type -->
                            <div class="mb-4">
                                <label for="question_type" class="block text-sm font-medium text-gray-700 mb-2">
                                    Question Type <span class="text-red-500">*</span>
                                </label>
                                <select id="question_type" 
                                        name="question_type" 
                                        required 
                                        onchange="handleQuestionTypeChange(this.value)"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('question_type') border-red-300 @enderror">
                                    <option value="">Select Question Type</option>
                                    <option value="multiple_choice" {{ old('question_type') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                    <option value="true_false" {{ old('question_type') == 'true_false' ? 'selected' : '' }}>True/False</option>
                                    <option value="short_answer" {{ old('question_type') == 'short_answer' ? 'selected' : '' }}>Short Answer</option>
                                    <option value="essay" {{ old('question_type') == 'essay' ? 'selected' : '' }}>Essay</option>
                                    <option value="fill_in_blank" {{ old('question_type') == 'fill_in_blank' ? 'selected' : '' }}>Fill in the Blank</option>
                                </select>
                                @error('question_type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Additional Settings -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label for="difficulty_level" class="block text-sm font-medium text-gray-700 mb-2">
                                        Difficulty Level
                                    </label>
                                    <select id="difficulty_level" 
                                            name="difficulty_level" 
                                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="easy" {{ old('difficulty_level') == 'easy' ? 'selected' : '' }}>Easy</option>
                                        <option value="medium" {{ old('difficulty_level', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="hard" {{ old('difficulty_level') == 'hard' ? 'selected' : '' }}>Hard</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="points" class="block text-sm font-medium text-gray-700 mb-2">
                                        Points
                                    </label>
                                    <input type="number" 
                                           id="points" 
                                           name="points" 
                                           value="{{ old('points', 1) }}"
                                           min="0.25" 
                                           max="10" 
                                           step="0.25"
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="time_limit" class="block text-sm font-medium text-gray-700 mb-2">
                                        Time Limit (seconds)
                                    </label>
                                    <input type="number" 
                                           id="time_limit" 
                                           name="time_limit" 
                                           value="{{ old('time_limit') }}"
                                           min="10" 
                                           max="3600"
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="Optional">
                                </div>
                            </div>

                            <!-- Explanation -->
                            <div class="mb-4">
                                <label for="explanation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Explanation (Optional)
                                </label>
                                <textarea id="explanation" 
                                          name="explanation" 
                                          rows="3"
                                          class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                          placeholder="Explain the correct answer or provide additional context...">{{ old('explanation') }}</textarea>
                            </div>
                        </div>

                        <!-- Step 4: Answer Options -->
                        <div id="optionsSection" class="bg-yellow-50 p-4 rounded-lg" style="display: none;">
                            <h3 class="text-lg font-medium text-yellow-900 mb-4">Step 4: Answer Options</h3>
                            <div id="optionsContainer">
                                <!-- Options will be dynamically added here -->
                            </div>
                            <button type="button" 
                                    id="addOptionBtn" 
                                    onclick="addOption()" 
                                    class="mt-2 inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Option
                            </button>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4 border-t pt-6">
                            <a href="{{ route('super-admin.questions.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-6 rounded focus:outline-none focus:ring-2 focus:ring-gray-500">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Create Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let optionCount = 0;

        // Load subjects when university is selected
        async function loadSubjects(universityId) {
            const subjectSelect = document.getElementById('subject_id');
            
            if (!universityId) {
                subjectSelect.innerHTML = '<option value="">First select a University</option>';
                subjectSelect.disabled = true;
                return;
            }

            try {
                const response = await fetch(`/api/universities/${universityId}/subjects`);
                const subjects = await response.json();
                
                subjectSelect.innerHTML = '<option value="">Select a Subject</option>';
                subjects.forEach(subject => {
                    const option = document.createElement('option');
                    option.value = subject.id;
                    option.textContent = `${subject.name} (${subject.code})`;
                    subjectSelect.appendChild(option);
                });
                
                subjectSelect.disabled = false;
            } catch (error) {
                console.error('Error loading subjects:', error);
                subjectSelect.innerHTML = '<option value="">Error loading subjects</option>';
            }
        }

        // Handle question type changes
        function handleQuestionTypeChange(type) {
            const optionsSection = document.getElementById('optionsSection');
            const optionsContainer = document.getElementById('optionsContainer');
            
            // Clear existing options
            optionsContainer.innerHTML = '';
            optionCount = 0;
            
            if (type === 'multiple_choice') {
                optionsSection.style.display = 'block';
                // Add default 4 options
                for (let i = 0; i < 4; i++) {
                    addOption();
                }
            } else if (type === 'true_false') {
                optionsSection.style.display = 'block';
                addTrueFalseOptions();
            } else {
                optionsSection.style.display = 'none';
            }
        }

        // Add option for multiple choice
        function addOption() {
            optionCount++;
            const optionsContainer = document.getElementById('optionsContainer');
            const optionLabel = String.fromCharCode(64 + optionCount); // A, B, C, D...
            
            const optionDiv = document.createElement('div');
            optionDiv.className = 'flex items-center space-x-3 mb-3';
            optionDiv.innerHTML = `
                <div class="flex items-center">
                    <input type="radio" 
                           name="correct_option" 
                           value="${optionCount}" 
                           id="correct_${optionCount}"
                           required
                           class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                    <label for="correct_${optionCount}" class="ml-2 text-sm font-medium text-gray-700">
                        ${optionLabel}
                    </label>
                </div>
                <div class="flex-1">
                    <input type="text" 
                           name="options[${optionCount}][text]" 
                           placeholder="Enter option ${optionLabel}"
                           required
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <input type="hidden" name="options[${optionCount}][label]" value="${optionLabel}">
                </div>
                <button type="button" 
                        onclick="removeOption(this)" 
                        class="text-red-600 hover:text-red-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            `;
            
            optionsContainer.appendChild(optionDiv);
        }

        // Add True/False options
        function addTrueFalseOptions() {
            const optionsContainer = document.getElementById('optionsContainer');
            
            optionsContainer.innerHTML = `
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <input type="radio" 
                               name="correct_option" 
                               value="true" 
                               id="correct_true"
                               required
                               class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                        <label for="correct_true" class="text-sm font-medium text-gray-700">
                            True (Correct Answer)
                        </label>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="radio" 
                               name="correct_option" 
                               value="false" 
                               id="correct_false"
                               required
                               class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                        <label for="correct_false" class="text-sm font-medium text-gray-700">
                            False (Correct Answer)
                        </label>
                    </div>
                </div>
                <input type="hidden" name="options[1][text]" value="True">
                <input type="hidden" name="options[1][label]" value="T">
                <input type="hidden" name="options[2][text]" value="False">
                <input type="hidden" name="options[2][label]" value="F">
            `;
        }

        // Remove option
        function removeOption(button) {
            if (optionCount > 2) { // Keep at least 2 options
                button.parentElement.remove();
                optionCount--;
            }
        }
    </script>
</x-app-layout>