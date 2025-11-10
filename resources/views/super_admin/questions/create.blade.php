{{-- filepath: resources/views/super_admin/questions/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create New Question') }}
            </h2>
            <a href="{{ route('super-admin.questions.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Back to Questions
            </a>
        </div>
    </x-slot>

    <style>
        select:disabled {
            background-color: #f3f4f6;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .question-type-indicator {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }
        
        .indicator-multiple-choice { background-color: #dbeafe; color: #1e40af; }
        .indicator-true-false { background-color: #fef3c7; color: #92400e; }
        .indicator-short-answer { background-color: #d1fae5; color: #065f46; }
        .indicator-fill-blank { background-color: #e9d5ff; color: #6b21a8; }
    </style>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('super-admin.questions.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <!-- Hierarchy Selection -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Question Assignment</h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Country -->
                                <div>
                                    <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
                                        Country <span class="text-red-500">*</span>
                                    </label>
                                    <select name="country" id="country" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Country...</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country }}" {{ old('country') == $country ? 'selected' : '' }}>
                                                {{ $country }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- University -->
                                <div>
                                    <label for="university_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        University <span class="text-red-500">*</span>
                                    </label>
                                    <select name="university_id" id="university_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Country First...</option>
                                        @foreach($universities as $university)
                                            <option value="{{ $university->id }}" data-country="{{ $university->country }}" {{ old('university_id') == $university->id ? 'selected' : '' }}>
                                                {{ $university->name }} ({{ $university->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Category -->
                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Category <span class="text-red-500">*</span>
                                    </label>
                                    <select name="category_id" id="category_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Category...</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                <!-- Subject -->
                                <div>
                                    <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Subject <span class="text-red-500">*</span>
                                    </label>
                                    <select name="subject_id" id="subject_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select University First...</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" data-university="{{ $subject->university_id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }} ({{ $subject->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Exam (Optional) -->
                                <div>
                                    <label for="exam_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Exam <span class="text-red-500">*</span>
                                    </label>
                                    <select name="exam_id" id="exam_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Subject First...</option>
                                        @foreach($exams as $exam)
                                            <option value="{{ $exam->id }}" data-subject="{{ $exam->subject_id }}" {{ old('exam_id') == $exam->id ? 'selected' : '' }}>
                                                {{ $exam->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Selection Path Indicator -->
                            <div id="selection-path" class="mt-4 p-3 bg-gray-50 border border-gray-200 rounded-lg" style="display: none;">
                                <div class="flex items-center text-sm">
                                    <svg class="h-4 w-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="font-medium text-gray-700">Selection Path:</span>
                                    <span id="path-display" class="ml-2 text-gray-600"></span>
                                </div>
                            </div>

                            <!-- Info Message -->
                            <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="flex">
                                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <div class="ml-3">
                                        <p class="text-sm text-blue-700">
                                            <strong>Note:</strong> Questions are added to the question bank. You can
                                            later assign them to specific exams when creating or editing an exam.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Question Details -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Question Details</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Question Type -->
                                <div>
                                    <label for="question_type" class="block text-sm font-medium text-gray-700 mb-2">
                                        Question Type <span class="text-red-500">*</span>
                                    </label>
                                    <select name="question_type" id="question_type" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select type...</option>
                                        <option value="multiple_choice" {{ old('question_type') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                        <option value="true_false" {{ old('question_type') == 'true_false' ? 'selected' : '' }}>True/False</option>
                                        <option value="short_answer" {{ old('question_type') == 'short_answer' ? 'selected' : '' }}>Short Answer</option>
                                        <option value="fill_in_blank" {{ old('question_type') == 'fill_in_blank' ? 'selected' : '' }}>Fill in the Blank</option>
                                    </select>
                                </div>

                                <!-- Difficulty -->
                                <div>
                                    <label for="difficulty_level" class="block text-sm font-medium text-gray-700 mb-2">
                                        Difficulty Level <span class="text-red-500">*</span>
                                    </label>
                                    <select name="difficulty_level" id="difficulty_level" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select difficulty...</option>
                                        <option value="easy" {{ old('difficulty_level') == 'easy' ? 'selected' : '' }}>Easy</option>
                                        <option value="medium" {{ old('difficulty_level') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="hard" {{ old('difficulty_level') == 'hard' ? 'selected' : '' }}>Hard</option>
                                    </select>
                                </div>

                                <!-- Points -->
                                <div>
                                    <label for="points" class="block text-sm font-medium text-gray-700 mb-2">
                                        Points <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="points" id="points" step="0.1" min="0.1"
                                        value="{{ old('points', 1) }}" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>

                                <!-- Order -->
                                <div class="md:col-span-2">
                                    <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                                        Question Order <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="order" id="order" min="1"
                                        value="{{ old('order', 1) }}" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <!-- Question Content -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Question Content</h3>

                            <!-- Question Text -->
                            <div class="mb-6">
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                    Question Title <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" id="title" required
                                    value="{{ old('title') }}" placeholder="Enter question title..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- Question Description -->
                            <div class="mb-6">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Question Description <span class="text-red-500">*</span>
                                </label>
                                <textarea name="description" id="description" rows="4" required
                                    placeholder="Enter your question here..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                            </div>

                            <!-- Question Image -->
                            <div class="mb-6">
                                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                    Question Image (Optional)
                                </label>
                                <input type="file" name="image" id="image" accept="image/*"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="mt-1 text-xs text-gray-500">Max size: 2MB. Formats: JPG, PNG, GIF</p>
                            </div>

                            <!-- Multiple Choice Options -->
                            <div id="options-section" style="display: none;">
                                <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                    <p class="text-sm text-blue-800 flex items-start">
                                        <svg class="h-5 w-5 text-blue-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        <span><strong>Tip:</strong> Check the box(es) next to the correct answer(s). You can select multiple correct answers if needed.</span>
                                    </p>
                                </div>
                                
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    Answer Options <span class="text-red-500">*</span>
                                    <span class="text-xs font-normal text-gray-500 ml-2">(Check box to mark correct answer)</span>
                                </label>
                                <div id="options-container">
                                    <div class="flex items-center gap-3 mb-3 p-3 border-2 border-gray-200 rounded-lg hover:bg-gray-50">
                                        <input type="checkbox" name="correct_answers[]" id="option_check_0" value="A" 
                                               class="w-5 h-5 text-blue-600 focus:ring-blue-500 cursor-pointer rounded"
                                               onchange="updateCorrectOption()">
                                        <span class="font-semibold text-gray-700 min-w-[24px]">A.</span>
                                        <input type="hidden" name="options[0][label]" value="A">
                                        <input type="text" name="options[0][text]" class="option-text-input flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Enter option A" 
                                               onchange="this.parentElement.querySelector('.choice-value').value = this.value">
                                        <input type="hidden" name="choices[]" class="choice-value" value="">
                                    </div>
                                    <div class="flex items-center gap-3 mb-3 p-3 border-2 border-gray-200 rounded-lg hover:bg-gray-50">
                                        <input type="checkbox" name="correct_answers[]" id="option_check_1" value="B"
                                               class="w-5 h-5 text-blue-600 focus:ring-blue-500 cursor-pointer rounded"
                                               onchange="updateCorrectOption()">
                                        <span class="font-semibold text-gray-700 min-w-[24px]">B.</span>
                                        <input type="hidden" name="options[1][label]" value="B">
                                        <input type="text" name="options[1][text]" class="option-text-input flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Enter option B"
                                               onchange="this.parentElement.querySelector('.choice-value').value = this.value">
                                        <input type="hidden" name="choices[]" class="choice-value" value="">
                                    </div>
                                </div>
                                <button type="button" id="add-option-btn"
                                    class="mt-2 text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Another Option
                                </button>
                                
                                <!-- Hidden input to store combined correct answers for correct_option -->
                                <input type="hidden" name="correct_option" id="mc_correct_answers_hidden">
                            </div>

                            <!-- Correct Answer Section (Dynamic based on Question Type) -->
                            <div id="correct-answer-main-section" class="mt-6 p-4 bg-blue-50 border-2 border-blue-300 rounded-lg">
                                <label class="block text-sm font-semibold text-blue-900 mb-3">
                                    <span class="flex items-center">
                                        <svg class="h-5 w-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Define Correct Answer <span class="text-red-600 ml-1">*</span>
                                    </span>
                                </label>
                                
                                <div id="answer-input-area">
                                    <!-- True/False Radio Buttons -->
                                    <div id="tf-answer-section" style="display: none;">
                                        <p class="text-sm text-gray-700 font-medium mb-3">✓ Select the correct answer:</p>
                                        <div class="space-y-3">
                                            <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg hover:bg-green-50 hover:border-green-400 cursor-pointer transition-all duration-200 group">
                                                <input type="radio" name="correct_answer" value="True" {{ old('correct_answer') == 'True' ? 'checked' : '' }}
                                                    class="h-6 w-6 text-green-600 focus:ring-green-500 cursor-pointer"
                                                    onchange="document.getElementById('tf_correct_option').value = this.value">
                                                <span class="ml-4 text-lg font-semibold text-gray-800 group-hover:text-green-700 flex items-center">
                                                    <svg class="h-6 w-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                    </svg>
                                                    True
                                                </span>
                                            </label>
                                            <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg hover:bg-red-50 hover:border-red-400 cursor-pointer transition-all duration-200 group">
                                                <input type="radio" name="correct_answer" value="False" {{ old('correct_answer') == 'False' ? 'checked' : '' }}
                                                    class="h-6 w-6 text-red-600 focus:ring-red-500 cursor-pointer"
                                                    onchange="document.getElementById('tf_correct_option').value = this.value">
                                                <span class="ml-4 text-lg font-semibold text-gray-800 group-hover:text-red-700 flex items-center">
                                                    <svg class="h-6 w-6 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                    </svg>
                                                    False
                                                </span>
                                            </label>
                                        </div>
                                        <!-- Hidden inputs for validation -->
                                        <input type="hidden" name="choices[]" value="True">
                                        <input type="hidden" name="choices[]" value="False">
                                        <input type="hidden" name="correct_option" id="tf_correct_option" value="">
                                    </div>

                                    <!-- Multiple Choice Radio Buttons (Not Used - Integrated into options) -->
                                    <div id="mc-answer-section" style="display: none;">
                                        <!-- Radio buttons are now integrated into the options section above -->
                                    </div>

                                    <!-- Short Answer Section -->
                                    <div id="short-answer-section" style="display: none;">
                                        <label class="block text-sm text-gray-700 font-medium mb-3">
                                            ✓ Enter the correct answer:
                                        </label>
                                        <textarea name="correct_answer" id="short_answer_text" rows="3"
                                            placeholder="Type the exact answer here..."
                                            class="w-full rounded-lg border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 p-3 text-base">{{ old('correct_answer') }}</textarea>
                                        <p class="mt-2 text-xs text-gray-600 italic flex items-start">
                                            <svg class="h-4 w-4 text-gray-400 mr-1 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                            </svg>
                                            <span>Students' answers will be compared with this text (case-sensitive).</span>
                                        </p>
                                    </div>

                                    <!-- Fill in the Blank Section (Multiple Blanks Support) -->
                                    <div id="fill-blank-section" style="display: none;">
                                        <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                            <p class="text-sm text-yellow-800 flex items-start">
                                                <svg class="h-5 w-5 text-yellow-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                                </svg>
                                                <span><strong>Tip:</strong> Use underscores (___) in your question to mark blanks. Example: "I ___ you ___"<br>
                                                Then enter the answers below in order.<br>
                                                <strong>Multiple answers:</strong> Use | to separate alternatives. Example: "see|saw" accepts both.</span>
                                            </p>
                                        </div>
                                        
                                        <label class="block text-sm text-gray-700 font-medium mb-3">
                                            ✓ Enter the correct answers for each blank (in order):
                                        </label>
                                        
                                        <div id="blanks-container" class="space-y-3">
                                            <div class="flex items-center gap-3 p-3 bg-white border-2 border-blue-200 rounded-lg">
                                                <span class="flex items-center justify-center w-8 h-8 bg-blue-600 text-white font-bold rounded-full text-sm flex-shrink-0">1</span>
                                                <div class="flex-1">
                                                    <label class="text-xs text-gray-600 mb-1 block">First Blank Answer:</label>
                                                    <input type="text" name="blanks[0]" placeholder="Enter answer (use | for alternatives, e.g. see|saw)" 
                                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                           onchange="updateFillBlankAnswer()">
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3 p-3 bg-white border-2 border-blue-200 rounded-lg">
                                                <span class="flex items-center justify-center w-8 h-8 bg-blue-600 text-white font-bold rounded-full text-sm flex-shrink-0">2</span>
                                                <div class="flex-1">
                                                    <label class="text-xs text-gray-600 mb-1 block">Second Blank Answer:</label>
                                                    <input type="text" name="blanks[1]" placeholder="Enter answer (use | for alternatives, e.g. see|saw)" 
                                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                           onchange="updateFillBlankAnswer()">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-3 flex gap-2">
                                            <button type="button" id="add-blank-btn"
                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                Add Another Blank
                                            </button>
                                        </div>
                                        
                                        <input type="hidden" name="correct_answer" id="fill_blank_hidden">
                                        
                                        <p class="mt-3 text-xs text-gray-600 italic flex items-start">
                                            <svg class="h-4 w-4 text-gray-400 mr-1 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                            </svg>
                                            <span>Answers will be stored in order. Students must fill blanks in the correct sequence.</span>
                                        </p>
                                    </div>

                                    <!-- Old text-answer-section kept for backwards compatibility -->
                                    <div id="text-answer-section" style="display: none;">
                                        <textarea name="correct_answer_backup" id="text_correct_answer" rows="4"
                                            placeholder="Type the exact answer here..."
                                            class="w-full rounded-lg border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 p-3 text-base">{{ old('correct_answer') }}</textarea>
                                    </div>

                                    <!-- Default Message -->
                                    <div id="no-type-selected-message" style="display: none;">
                                        <div class="flex items-center p-4 bg-gray-100 rounded-lg border-2 border-gray-300">
                                            <svg class="h-6 w-6 text-gray-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                            </svg>
                                            <p class="text-sm text-gray-600 italic">Please select a question type above to define the correct answer.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Explanation -->
                            <div class="mt-6">
                                <label for="explanation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Explanation (Optional)
                                </label>
                                <textarea name="explanation" id="explanation" rows="3"
                                    placeholder="Provide an explanation for the correct answer..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('explanation') }}</textarea>
                            </div>

                            <!-- Active Status -->
                            <div class="mt-6 flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" checked
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                <label for="is_active" class="ml-2 text-sm text-gray-700">
                                    Active (visible to students)
                                </label>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                            <a href="{{ route('super-admin.questions.index') }}"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-6 rounded-lg">
                                Cancel
                            </a>
                            <button type="submit" id="submit-btn"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                                Create Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let optionCount = 2;
        const optionLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

            // Function to update the correct_option hidden field whenever checkboxes change
            function updateCorrectOption() {
                const checkedBoxes = document.querySelectorAll('#options-section input[name="correct_answers[]"]:checked');
                const correctAnswers = [];
                checkedBoxes.forEach(function(checkbox) {
                    correctAnswers.push(checkbox.value);
                });
                const hiddenInput = document.getElementById('mc_correct_answers_hidden');
                if (hiddenInput) {
                    hiddenInput.value = correctAnswers.join('|||');
                    console.log('Updated correct_option:', hiddenInput.value);
                }
            }
            
            // Function to update fill blank correct_answer field
            function updateFillBlankAnswer() {
                const blankInputs = document.querySelectorAll('input[name^="blanks["]');
                const answers = [];
                blankInputs.forEach(function(input) {
                    const value = input.value.trim();
                    if (value) {
                        answers.push(value);
                    }
                });
                const hiddenInput = document.getElementById('fill_blank_hidden');
                if (hiddenInput) {
                    hiddenInput.value = answers.join('|||');
                    console.log('Updated fill_blank answer:', hiddenInput.value);
                }
            }

            function toggleChoices() {
                console.log('=== toggleChoices called ===');
                
                const questionType = document.getElementById('question_type').value;
                const optionsSection = document.getElementById('options-section');

                // New answer sections
                const tfAnswerSection = document.getElementById('tf-answer-section');
                const mcAnswerSection = document.getElementById('mc-answer-section');
                const shortAnswerSection = document.getElementById('short-answer-section');
                const fillBlankSection = document.getElementById('fill-blank-section');
                const textAnswerSection = document.getElementById('text-answer-section');
                const noTypeMessage = document.getElementById('no-type-selected-message');

                console.log('Question type:', questionType);

                // Hide all sections first
                if (optionsSection) optionsSection.style.display = 'none';
                if (tfAnswerSection) tfAnswerSection.style.display = 'none';
                if (mcAnswerSection) mcAnswerSection.style.display = 'none';
                if (shortAnswerSection) shortAnswerSection.style.display = 'none';
                if (fillBlankSection) fillBlankSection.style.display = 'none';
                if (textAnswerSection) textAnswerSection.style.display = 'none';
                if (noTypeMessage) noTypeMessage.style.display = 'none';
                
                console.log('All sections hidden');
                
                    // Manage answer inputs depending on selected type. We preserve the textarea value
                const textCorrectAnswer = document.getElementById('text_correct_answer');
                const shortAnswerText = document.getElementById('short_answer_text');
                const fillBlankHidden = document.getElementById('fill_blank_hidden');
                const radioButtons = document.querySelectorAll('input[type="radio"][name="correct_answer"]');
                
                // Disable ALL correct_answer fields by default
                if (textCorrectAnswer) {
                    textCorrectAnswer.disabled = true;
                }
                if (shortAnswerText) {
                    shortAnswerText.disabled = true;
                }
                if (fillBlankHidden) {
                    fillBlankHidden.disabled = true;
                }
                
                radioButtons.forEach(function(radio) {
                    radio.checked = false;
                    radio.disabled = true; // Disable so they won't be submitted
                });
                
                // Disable ALL multiple choice fields by default
                if (optionsSection) {
                    optionsSection.querySelectorAll('input, textarea, select').forEach(function(input) {
                        input.disabled = true;
                    });
                }
                
                console.log('All sections hidden and previous answers cleared');
                    console.log('All sections hidden and inputs adjusted for type:', questionType);

                if (questionType === 'multiple_choice') {
                    console.log('Showing multiple choice sections');
                    // Show options section with integrated checkboxes
                    if (optionsSection) {
                        optionsSection.style.display = 'block';
                        
                        // Re-enable all multiple choice inputs
                        optionsSection.querySelectorAll('input, textarea, select').forEach(function(input) {
                            input.disabled = false;
                        });
                    }
                    
                    // Enable checkboxes in the options section
                    const mcCheckboxes = optionsSection.querySelectorAll('input[type="checkbox"][name="correct_answers[]"]');
                    mcCheckboxes.forEach(function(checkbox) {
                        checkbox.disabled = false;
                    });
                    
                    // Reset to default options if needed
                    const container = document.getElementById('options-container');
                    if (container && (container.children.length === 0 || container.querySelector('input[readonly]'))) {
                        container.innerHTML = 
                            '<div class="flex items-center gap-3 mb-3 p-3 border-2 border-gray-200 rounded-lg hover:bg-gray-50" data-option-index="0">' +
                            '<input type="checkbox" name="correct_answers[]" id="option_check_0" value="A" ' +
                            'class="w-5 h-5 text-blue-600 focus:ring-blue-500 cursor-pointer rounded">' +
                            '<span class="font-semibold text-gray-700 min-w-[24px]">A.</span>' +
                            '<input type="hidden" name="options[0][label]" value="A">' +
                            '<input type="text" name="options[0][text]" placeholder="Enter option A" ' +
                            'class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">' +
                            '</div>' +
                            '<div class="flex items-center gap-3 mb-3 p-3 border-2 border-gray-200 rounded-lg hover:bg-gray-50" data-option-index="1">' +
                            '<input type="checkbox" name="correct_answers[]" id="option_check_1" value="B" ' +
                            'class="w-5 h-5 text-blue-600 focus:ring-blue-500 cursor-pointer rounded">' +
                            '<span class="font-semibold text-gray-700 min-w-[24px]">B.</span>' +
                            '<input type="hidden" name="options[1][label]" value="B">' +
                            '<input type="text" name="options[1][text]" placeholder="Enter option B" ' +
                            'class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">' +
                            '</div>';
                        optionCount = 2;
                    }
                    
                } else if (questionType === 'true_false') {
                    console.log('Showing true/false sections');
                    // Show True/False answer section (NOT the options section)
                    if (tfAnswerSection) {
                        tfAnswerSection.style.display = 'block';
                        // Re-enable radio buttons for true/false
                        const tfRadios = tfAnswerSection.querySelectorAll('input[type="radio"][name="correct_answer"]');
                        tfRadios.forEach(function(radio) {
                            radio.disabled = false;
                        });
                    }
                    
                    // For True/False, we need to populate the options array for backend
                    const container = document.getElementById('options-container');
                    if (container) {
                        container.innerHTML = 
                            '<div class="flex items-center gap-2 mb-2" style="display:none;">' +
                            '<input type="hidden" name="options[0][label]" value="A">' +
                            '<input type="hidden" name="options[0][text]" value="True">' +
                            '</div>' +
                            '<div class="flex items-center gap-2 mb-2" style="display:none;">' +
                            '<input type="hidden" name="options[1][label]" value="B">' +
                            '<input type="hidden" name="options[1][text]" value="False">' +
                            '</div>';
                        optionCount = 2;
                    }
                    
                } else if (questionType === 'short_answer') {
                    console.log('Showing short answer section');
                    if (shortAnswerSection) {
                        shortAnswerSection.style.display = 'block';
                    }
                    // Enable the short answer textarea
                    const shortAnswerText = document.getElementById('short_answer_text');
                    if (shortAnswerText) {
                        shortAnswerText.disabled = false;
                    }
                    
                } else if (questionType === 'fill_in_blank') {
                    console.log('Showing fill in blank section');
                    if (fillBlankSection) {
                        fillBlankSection.style.display = 'block';
                    }
                    // Enable the fill blank hidden input
                    const fillBlankHidden = document.getElementById('fill_blank_hidden');
                    if (fillBlankHidden) {
                        fillBlankHidden.disabled = false;
                    }
                    
                } else {
                    console.log('No question type selected - showing message');
                    // No question type selected
                    if (noTypeMessage) {
                        noTypeMessage.style.display = 'block';
                        noTypeMessage.style.visibility = 'visible';
                    }
                }
                
                console.log('Toggle complete. Final state:', {
                    questionType: questionType,
                    optionsDisplay: optionsSection ? optionsSection.style.display : 'N/A',
                    tfAnswerDisplay: tfAnswerSection ? tfAnswerSection.style.display : 'N/A',
                    mcAnswerDisplay: mcAnswerSection ? mcAnswerSection.style.display : 'N/A',
                    textAnswerDisplay: textAnswerSection ? textAnswerSection.style.display : 'N/A',
                    noTypeDisplay: noTypeMessage ? noTypeMessage.style.display : 'N/A'
                });
                
                // Double-check: ensure only one section is visible
                if (!questionType || questionType === '') {
                    console.log('✓ Showing default message (no type selected)');
                } else {
                    console.log('✓ Showing section for type:', questionType);
                }
            }

            // Update multiple choice answer options
            function updateMCAnswers() {
                const container = document.getElementById('options-container');
                const mcAnswerOptions = document.getElementById('mc-answer-options');
                const options = container.querySelectorAll('input[type="text"]:not([readonly])');
                
                if (!mcAnswerOptions) return;
                
                mcAnswerOptions.innerHTML = '';
                
                options.forEach(function(input, index) {
                    const label = optionLabels[index];
                    const optionText = input.value.trim() || '(Please enter option text above first)';
                    const isDisabled = !input.value.trim();
                    
                    const optionLabel = document.createElement('label');
                    optionLabel.className = 'flex items-start p-4 border-2 rounded-lg transition-all duration-200 cursor-pointer';
                    
                    if (isDisabled) {
                        optionLabel.className += ' border-gray-200 bg-gray-50 opacity-60 cursor-not-allowed';
                    } else {
                        optionLabel.className += ' border-gray-300 hover:bg-blue-50 hover:border-blue-400';
                    }
                    
                    const radioHtml = '<input type="radio" name="correct_answer" value="' + label + '" ' +
                        (isDisabled ? 'disabled' : '') + ' ' +
                        'class="h-6 w-6 text-blue-600 focus:ring-blue-500 cursor-pointer mt-0.5 flex-shrink-0">';
                    
                    const textHtml = '<span class="ml-4 text-base flex-1">' +
                        '<strong class="text-lg font-bold text-gray-800">' + label + '.</strong> ' +
                        '<span class="text-gray-700 ' + (isDisabled ? 'italic text-gray-400' : '') + '">' + optionText + '</span>' +
                        '</span>';
                    
                    optionLabel.innerHTML = radioHtml + textHtml;
                    mcAnswerOptions.appendChild(optionLabel);
                });
                
                if (options.length === 0) {
                    mcAnswerOptions.innerHTML = '<div class="flex items-center p-4 bg-yellow-50 border-2 border-yellow-200 rounded-lg">' +
                        '<svg class="h-5 w-5 text-yellow-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">' +
                        '<path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>' +
                        '</svg>' +
                        '<p class="text-sm text-yellow-800 font-medium">No options available. Please add options above first.</p>' +
                        '</div>';
                }
            }

            function addOption() {
                const questionType = document.getElementById('question_type').value;
                if (questionType === 'true_false') return;
                if (optionCount >= optionLabels.length) {
                    alert('Maximum ' + optionLabels.length + ' options allowed.');
                    return;
                }

                const container = document.getElementById('options-container');
                const optionDiv = document.createElement('div');
                optionDiv.className = 'flex items-center gap-3 mb-3 p-3 border-2 border-gray-200 rounded-lg hover:bg-gray-50';
                optionDiv.setAttribute('data-option-index', optionCount);
                optionDiv.innerHTML = 
                    '<input type="checkbox" name="correct_answers[]" id="option_check_' + optionCount + '" value="' + optionLabels[optionCount] + '" ' +
                    'class="w-5 h-5 text-blue-600 focus:ring-blue-500 cursor-pointer rounded" onchange="updateCorrectOption()">' +
                    '<span class="font-semibold text-gray-700 min-w-[24px]">' + optionLabels[optionCount] + '.</span>' +
                    '<input type="hidden" name="options[' + optionCount + '][label]" value="' + optionLabels[optionCount] + '">' +
                    '<input type="text" name="options[' + optionCount + '][text]" placeholder="Enter option ' + optionLabels[optionCount] + '" ' +
                    'class="option-text-input flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" ' +
                    'onchange="this.parentElement.querySelector(\'.choice-value\').value = this.value">' +
                    '<input type="hidden" name="choices[]" class="choice-value" value="">' +
                    '<button type="button" onclick="removeOption(this)" class="text-red-600 hover:text-red-800 px-3 py-1 text-sm font-semibold hover:bg-red-50 rounded transition">✕</button>';
                container.appendChild(optionDiv);
                
                optionCount++;
            }

            function removeOption(button) {
                const questionType = document.getElementById('question_type').value;
                if (questionType === 'true_false') return;
                
                const container = document.getElementById('options-container');
                
                if (container.children.length <= 2) {
                    alert('You must have at least 2 options.');
                    return;
                }
                
                button.parentElement.remove();
                optionCount--;
                
                // Rebuild the options with correct indices
                const allOptions = container.querySelectorAll('div[data-option-index]');
                allOptions.forEach(function (div, index) {
                    div.setAttribute('data-option-index', index);
                    
                    const checkbox = div.querySelector('input[type="checkbox"]');
                    if (checkbox) {
                        checkbox.value = optionLabels[index];
                        checkbox.id = 'option_check_' + index;
                    }
                    
                    const span = div.querySelector('span.font-semibold');
                    if (span) {
                        span.textContent = optionLabels[index] + '.';
                    }
                    
                    const hiddenInput = div.querySelector('input[type="hidden"]');
                    if (hiddenInput) {
                        hiddenInput.value = optionLabels[index];
                        hiddenInput.name = 'options[' + index + '][label]';
                    }
                    
                    const textInput = div.querySelector('input[type="text"]');
                    if (textInput && !textInput.readOnly) {
                        textInput.placeholder = 'Enter option ' + optionLabels[index];
                        textInput.name = 'options[' + index + '][text]';
                    }
                });
            }

            // Fill in the Blank functions
            let blankCount = 2;
            
            function addBlank() {
                if (blankCount >= 10) {
                    alert('Maximum 10 blanks allowed.');
                    return;
                }
                
                const container = document.getElementById('blanks-container');
                const blankDiv = document.createElement('div');
                blankDiv.className = 'flex items-center gap-3 p-3 bg-white border-2 border-blue-200 rounded-lg';
                blankDiv.innerHTML = 
                    '<span class="flex items-center justify-center w-8 h-8 bg-blue-600 text-white font-bold rounded-full text-sm flex-shrink-0">' + (blankCount + 1) + '</span>' +
                    '<div class="flex-1">' +
                    '<label class="text-xs text-gray-600 mb-1 block">Blank #' + (blankCount + 1) + ' Answer:</label>' +
                    '<input type="text" name="blanks[' + blankCount + ']" placeholder="Enter answer (use | for alternatives, e.g. see|saw)" ' +
                    'class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" ' +
                    'onchange="updateFillBlankAnswer()">' +
                    '</div>' +
                    '<button type="button" onclick="removeBlank(this)" class="text-red-600 hover:text-red-800 px-3 py-1 text-sm font-semibold hover:bg-red-50 rounded transition">✕</button>';
                container.appendChild(blankDiv);
                blankCount++;
            }
            
            function removeBlank(button) {
                const container = document.getElementById('blanks-container');
                if (container.children.length <= 1) {
                    alert('You must have at least 1 blank.');
                    return;
                }
                
                button.parentElement.remove();
                blankCount--;
                
                // Renumber the blanks
                const allBlanks = container.querySelectorAll('div.flex');
                allBlanks.forEach(function (div, index) {
                    const numberSpan = div.querySelector('span.flex');
                    if (numberSpan) {
                        numberSpan.textContent = (index + 1);
                    }
                    
                    const label = div.querySelector('label');
                    if (label) {
                        label.textContent = 'Blank #' + (index + 1) + ' Answer:';
                    }
                    
                    const input = div.querySelector('input[type="text"]');
                    if (input) {
                        input.name = 'blanks[' + index + ']';
                        input.placeholder = 'Enter answer for blank #' + (index + 1);
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function () {
                console.log('DOM Content Loaded - Initializing...');
                
                // Add form submit validation
                const form = document.querySelector('form');
                if (form) {
                    let isSubmitting = false; // Prevent double submission
                    
                    form.addEventListener('submit', function(e) {
                        // ALWAYS prevent default first, then we'll submit manually if validation passes
                        e.preventDefault();
                        
                        if (isSubmitting) {
                            return false;
                        }
                        
                        const questionType = document.getElementById('question_type').value;
                        console.log('=== FORM SUBMIT EVENT TRIGGERED ===');
                        console.log('Form submitting with question type:', questionType);
                        
                        if (questionType === 'multiple_choice') {
                            console.log('Processing multiple choice submission...');
                            
                            // Get the options section
                            const optionsSection = document.getElementById('options-section');
                            console.log('Options section found:', !!optionsSection);
                            console.log('Options section display:', optionsSection ? optionsSection.style.display : 'N/A');
                            
                            if (!optionsSection || optionsSection.style.display === 'none') {
                                alert('Error: Options section is not visible. Please select Multiple Choice question type first.');
                                return false;
                            }
                            
                            // Sync option texts to choices[] hidden inputs
                            const optionRows = optionsSection.querySelectorAll('#options-container > div');
                            console.log('Found', optionRows.length, 'option rows');
                            
                            let hasEmptyOption = false;
                            
                            optionRows.forEach(function(row, idx) {
                                const textInput = row.querySelector('input[type="text"][name*="options"][name*="text"]');
                                const choiceInput = row.querySelector('input.choice-value');
                                
                                if (textInput && choiceInput) {
                                    const value = textInput.value.trim();
                                    console.log('Option ' + idx + ' text:', value);
                                    
                                    if (!value) {
                                        hasEmptyOption = true;
                                    }
                                    
                                    // Sync the text value to the choices[] hidden input
                                    choiceInput.value = value;
                                }
                            });
                            
                            if (hasEmptyOption) {
                                alert('Please fill in all option texts.');
                                return false;
                            }
                            
                            if (optionRows.length < 2) {
                                alert('You need at least 2 options for a multiple choice question.');
                                return false;
                            }
                            
                            // Check if at least one answer is selected
                            const checkedBoxes = optionsSection.querySelectorAll('input[name="correct_answers[]"]:checked');
                            console.log('Checked boxes:', checkedBoxes.length);
                            
                            if (checkedBoxes.length === 0) {
                                alert('Please check at least one correct answer.');
                                return false;
                            }
                            
                            // Collect all checked answers and combine them
                            const correctAnswers = [];
                            checkedBoxes.forEach(function(checkbox) {
                                correctAnswers.push(checkbox.value);
                                console.log('Checked answer:', checkbox.value);
                            });
                            
                            const correctAnswerString = correctAnswers.join('|||');
                            console.log('Correct answers combined:', correctAnswerString);
                            
                            // Store in hidden field with delimiter for correct_option
                            const hiddenInput = document.getElementById('mc_correct_answers_hidden');
                            if (hiddenInput) {
                                hiddenInput.value = correctAnswerString;
                                console.log('Set correct_option to:', hiddenInput.value);
                            } else {
                                console.error('Hidden input mc_correct_answers_hidden not found!');
                            }
                            
                            // Debug: Log all form data before submission
                            console.log('=== FORM DATA DEBUG ===');
                            const allChoices = form.querySelectorAll('input[name="choices[]"]');
                            console.log('Total choices[] inputs:', allChoices.length);
                            allChoices.forEach(function(choice, idx) {
                                console.log(' - choices[' + idx + '] =', choice.value);
                            });
                            const allOptions = form.querySelectorAll('input[name^="options["]');
                            console.log('Total options[] inputs:', allOptions.length);
                            allOptions.forEach(function(option) {
                                console.log(' -', option.name, '=', option.value);
                            });
                            console.log('correct_option:', hiddenInput ? hiddenInput.value : 'NOT FOUND');
                            console.log('=== SUBMITTING FORM ===');
                            
                            isSubmitting = true;
                            // Now submit the form
                            form.submit();
                            return;
                            
                        } else if (questionType === 'true_false') {
                            const selectedTF = document.querySelector('input[name="correct_answer"]:checked');
                            if (!selectedTF) {
                                alert('Please select whether the answer is True or False.');
                                return false;
                            }
                        } else if (questionType === 'short_answer') {
                            const shortAnswer = document.getElementById('short_answer_text');
                            if (shortAnswer && !shortAnswer.value.trim()) {
                                alert('Please enter the correct answer.');
                                return false;
                            }
                        } else if (questionType === 'fill_in_blank') {
                            // Collect all blank answers and combine them
                            const blankInputs = document.querySelectorAll('input[name^="blanks["]');
                            const answers = [];
                            let hasEmpty = false;
                            
                            blankInputs.forEach(function(input) {
                                const value = input.value.trim();
                                if (!value) {
                                    hasEmpty = true;
                                }
                                answers.push(value);
                            });
                            
                            if (hasEmpty) {
                                alert('Please fill in all blank answers.');
                                return false;
                            }
                            
                            // Combine answers with a delimiter (e.g., "|||")
                            const hiddenInput = document.getElementById('fill_blank_hidden');
                            if (hiddenInput) {
                                hiddenInput.value = answers.join('|||');
                            }
                        }
                        
                        // If we get here, validation passed for other question types, submit the form
                        console.log('=== SUBMITTING FORM (other question type) ===');
                        isSubmitting = true;
                        form.submit();
                    });
                }
                
                // Add event listener for add option button
                const addOptionBtn = document.getElementById('add-option-btn');
                if (addOptionBtn) {
                    addOptionBtn.addEventListener('click', addOption);
                }
                
                // Add event listener for add blank button
                const addBlankBtn = document.getElementById('add-blank-btn');
                if (addBlankBtn) {
                    addBlankBtn.addEventListener('click', addBlank);
                }
                
                // Initialize question type toggle and add event listener
                const questionTypeSelect = document.getElementById('question_type');
                if (questionTypeSelect) {
                    console.log('Question type select found, current value:', questionTypeSelect.value);
                    
                    // Add change event listener
                    questionTypeSelect.addEventListener('change', function() {
                        console.log('Question type changed via event listener to:', this.value);
                        toggleChoices();
                    });
                    
                    // Always call toggleChoices on page load to show the correct section
                    // (either the selected type's section or the default "no type selected" message)
                    toggleChoices();
                }

                const countrySelect = document.getElementById('country');
                const universitySelect = document.getElementById('university_id');
                const subjectSelect = document.getElementById('subject_id');
                const examSelect = document.getElementById('exam_id');
                const selectionPath = document.getElementById('selection-path');
                const pathDisplay = document.getElementById('path-display');

                // Store all options from server-side render
                const allUniversities = Array.from(universitySelect.options).filter(opt => opt.value);
                const allSubjects = Array.from(subjectSelect.options).filter(opt => opt.value);
                const allExams = Array.from(examSelect.options).filter(opt => opt.value);

                // Update selection path display
                function updateSelectionPath() {
                    const parts = [];
                    
                    if (countrySelect.value) {
                        parts.push(countrySelect.value);
                    }
                    
                    if (universitySelect.value && universitySelect.selectedIndex > 0) {
                        parts.push(universitySelect.options[universitySelect.selectedIndex].text);
                    }
                    
                    if (subjectSelect.value && subjectSelect.selectedIndex > 0) {
                        parts.push(subjectSelect.options[subjectSelect.selectedIndex].text);
                    }
                    
                    if (examSelect.value && examSelect.selectedIndex > 0) {
                        parts.push(examSelect.options[examSelect.selectedIndex].text);
                    }
                    
                    if (parts.length > 0) {
                        pathDisplay.textContent = parts.join(' → ');
                        selectionPath.style.display = 'block';
                    } else {
                        selectionPath.style.display = 'none';
                    }
                }

                // Filter universities based on country
                function filterUniversities() {
                    const selectedCountry = countrySelect.value;
                    const currentValue = universitySelect.value;
                    
                    // Clear university selection
                    universitySelect.innerHTML = '<option value="">Select University...</option>';
                    
                    if (!selectedCountry) {
                        universitySelect.innerHTML = '<option value="">Select Country First...</option>';
                        universitySelect.disabled = true;
                        filterSubjects(); // Clear dependent fields
                        updateSelectionPath();
                        return;
                    }

                    universitySelect.disabled = false;
                    let hasOptions = false;

                    // Add matching universities
                    allUniversities.forEach(function(option) {
                        if (option.dataset.country === selectedCountry) {
                            const newOption = option.cloneNode(true);
                            universitySelect.add(newOption);
                            hasOptions = true;
                            
                            // Restore previous selection if it still exists
                            if (option.value === currentValue) {
                                universitySelect.value = currentValue;
                            }
                        }
                    });

                    if (!hasOptions) {
                        universitySelect.innerHTML = '<option value="">No universities found</option>';
                        universitySelect.disabled = true;
                    }

                    // Only filter subjects if university selection changed
                    if (universitySelect.value !== currentValue) {
                        filterSubjects();
                    }
                    
                    updateSelectionPath();
                }

                // Filter subjects based on university
                function filterSubjects() {
                    const selectedUniversity = universitySelect.value;
                    const currentValue = subjectSelect.value;
                    
                    // Clear subject selection
                    subjectSelect.innerHTML = '<option value="">Select Subject...</option>';
                    examSelect.innerHTML = '<option value="">Select Subject First...</option>';
                    examSelect.disabled = true;
                    
                    if (!selectedUniversity) {
                        subjectSelect.innerHTML = '<option value="">Select University First...</option>';
                        subjectSelect.disabled = true;
                        filterExams(); // Clear dependent fields
                        updateSelectionPath();
                        return;
                    }

                    subjectSelect.disabled = false;
                    let hasOptions = false;

                    // Add matching subjects
                    allSubjects.forEach(function(option) {
                        if (option.dataset.university === selectedUniversity) {
                            const newOption = option.cloneNode(true);
                            subjectSelect.add(newOption);
                            hasOptions = true;
                            
                            // Restore previous selection if it still exists
                            if (option.value === currentValue) {
                                subjectSelect.value = currentValue;
                            }
                        }
                    });

                    if (!hasOptions) {
                        subjectSelect.innerHTML = '<option value="">No subjects found</option>';
                        subjectSelect.disabled = true;
                    }

                    // Only filter exams if subject selection changed
                    if (subjectSelect.value !== currentValue) {
                        filterExams();
                    }
                    
                    updateSelectionPath();
                }

                // Filter exams based on subject
                function filterExams() {
                    const selectedSubject = subjectSelect.value;
                    const currentValue = examSelect.value;
                    
                    // Clear exam selection
                    examSelect.innerHTML = '<option value="">Select Exam...</option>';
                    
                    if (!selectedSubject) {
                        examSelect.innerHTML = '<option value="">Select Subject First...</option>';
                        examSelect.disabled = true;
                        updateSelectionPath();
                        return;
                    }

                    examSelect.disabled = false;
                    let hasOptions = false;

                    // Add matching exams
                    allExams.forEach(function(option) {
                        if (option.dataset.subject === selectedSubject) {
                            const newOption = option.cloneNode(true);
                            examSelect.add(newOption);
                            hasOptions = true;
                            
                            // Restore previous selection if it still exists
                            if (option.value === currentValue) {
                                examSelect.value = currentValue;
                            }
                        }
                    });

                    if (!hasOptions) {
                        examSelect.innerHTML = '<option value="">No exams found</option>';
                        examSelect.disabled = true;
                    }
                    
                    updateSelectionPath();
                }

                // Event listeners for cascading dropdowns
                if (countrySelect) {
                    countrySelect.addEventListener('change', function() {
                        console.log('Country changed to:', this.value);
                        filterUniversities();
                    });
                }

                if (universitySelect) {
                    universitySelect.addEventListener('change', function() {
                        console.log('University changed to:', this.value);
                        filterSubjects();
                    });
                }

                if (subjectSelect) {
                    subjectSelect.addEventListener('change', function() {
                        console.log('Subject changed to:', this.value);
                        filterExams();
                    });
                }

                if (examSelect) {
                    examSelect.addEventListener('change', function() {
                        console.log('Exam changed to:', this.value);
                        updateSelectionPath();
                    });
                }

                // Initialize filters on page load (for old values after validation errors)
                if (countrySelect.value) {
                    filterUniversities();
                    
                    if (universitySelect.value) {
                        filterSubjects();
                        
                        if (subjectSelect.value) {
                            filterExams();
                        }
                    }
                } else {
                    // Disable dependent fields on initial load
                    universitySelect.disabled = true;
                    subjectSelect.disabled = true;
                    examSelect.disabled = true;
                }
            });
    </script>
</x-app-layout>