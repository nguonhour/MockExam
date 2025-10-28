<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create New Question') }}
            </h2>
            <a href="{{ route('admin.questions.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Questions
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.questions.store') }}" id="questionForm">
                        @csrf
                        
                        <!-- Exam Selection -->
                        <div class="mb-6">
                            <label for="exam_id" class="block text-sm font-medium text-gray-700 mb-2">Select Exam *</label>
                            <select id="exam_id" 
                                    name="exam_id" 
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('exam_id') border-red-300 @enderror">
                                <option value="">Choose an exam...</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}" {{ old('exam_id') == $exam->id ? 'selected' : '' }}>
                                        {{ $exam->title }} ({{ $exam->category->name ?? 'No Category' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('exam_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Question Title -->
                        <div class="mb-6">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Question Title *</label>
                            <input type="text" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title') }}"
                                   required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('title') border-red-300 @enderror">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Question Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Question Description *</label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4" 
                                      required
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-300 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Question Type -->
                        <div class="mb-6">
                            <label for="question_type" class="block text-sm font-medium text-gray-700 mb-2">Question Type *</label>
                            <select id="question_type" 
                                    name="question_type" 
                                    required
                                    onchange="toggleChoicesSection()"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('question_type') border-red-300 @enderror">
                                <option value="multiple_choice" {{ old('question_type', 'multiple_choice') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                <option value="true_false" {{ old('question_type') == 'true_false' ? 'selected' : '' }}>True/False</option>
                                <option value="essay" {{ old('question_type') == 'essay' ? 'selected' : '' }}>Essay</option>
                                <option value="fill_blank" {{ old('question_type') == 'fill_blank' ? 'selected' : '' }}>Fill in the Blank</option>
                            </select>
                            @error('question_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Choices Section (for multiple choice) -->
                        <div id="choices-section" class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Answer Choices *</label>
                            <div id="choices-container">
                                @if(old('choices'))
                                    @foreach(old('choices') as $index => $choice)
                                        <div class="choice-item flex items-center mb-2">
                                            <input type="text" 
                                                   name="choices[]" 
                                                   value="{{ $choice }}"
                                                   placeholder="Choice {{ $index + 1 }}"
                                                   class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mr-2">
                                            @if($index > 1)
                                                <button type="button" onclick="removeChoice(this)" class="text-red-600 hover:text-red-800">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <div class="choice-item flex items-center mb-2">
                                        <input type="text" 
                                               name="choices[]" 
                                               placeholder="Choice 1"
                                               class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mr-2">
                                    </div>
                                    <div class="choice-item flex items-center mb-2">
                                        <input type="text" 
                                               name="choices[]" 
                                               placeholder="Choice 2"
                                               class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mr-2">
                                    </div>
                                @endif
                            </div>
                            <button type="button" onclick="addChoice()" class="mt-2 inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-indigo-600 bg-indigo-100 hover:bg-indigo-200">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add Choice
                            </button>
                            @error('choices')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Correct Answer -->
                        <div class="mb-6">
                            <label for="correct_answer" class="block text-sm font-medium text-gray-700 mb-2">Correct Answer *</label>
                            <input type="text" 
                                   id="correct_answer" 
                                   name="correct_answer" 
                                   value="{{ old('correct_answer') }}"
                                   required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('correct_answer') border-red-300 @enderror">
                            <p class="mt-1 text-sm text-gray-500">For multiple choice: enter the exact text of the correct choice. For True/False: enter "True" or "False".</p>
                            @error('correct_answer')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Explanation -->
                        <div class="mb-6">
                            <label for="explanation" class="block text-sm font-medium text-gray-700 mb-2">Explanation (Optional)</label>
                            <textarea id="explanation" 
                                      name="explanation" 
                                      rows="3"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('explanation') border-red-300 @enderror">{{ old('explanation') }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">Provide an explanation that will be shown after the question is answered.</p>
                            @error('explanation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Points, Difficulty, and Order -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div>
                                <label for="points" class="block text-sm font-medium text-gray-700 mb-2">Points *</label>
                                <input type="number" 
                                       id="points" 
                                       name="points" 
                                       value="{{ old('points', '1.0') }}"
                                       step="0.1"
                                       min="0.1"
                                       required
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('points') border-red-300 @enderror">
                                @error('points')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="difficulty_level" class="block text-sm font-medium text-gray-700 mb-2">Difficulty Level *</label>
                                <select id="difficulty_level" 
                                        name="difficulty_level" 
                                        required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('difficulty_level') border-red-300 @enderror">
                                    <option value="easy" {{ old('difficulty_level', 'easy') == 'easy' ? 'selected' : '' }}>Easy</option>
                                    <option value="medium" {{ old('difficulty_level') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="hard" {{ old('difficulty_level') == 'hard' ? 'selected' : '' }}>Hard</option>
                                </select>
                                @error('difficulty_level')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="order" class="block text-sm font-medium text-gray-700 mb-2">Order *</label>
                                <input type="number" 
                                       id="order" 
                                       name="order" 
                                       value="{{ old('order', '1') }}"
                                       min="1"
                                       required
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('order') border-red-300 @enderror">
                                @error('order')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Time Limit -->
                        <div class="mb-6">
                            <label for="time_limit" class="block text-sm font-medium text-gray-700 mb-2">Time Limit (Optional)</label>
                            <input type="number" 
                                   id="time_limit" 
                                   name="time_limit" 
                                   value="{{ old('time_limit') }}"
                                   min="1"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('time_limit') border-red-300 @enderror">
                            <p class="mt-1 text-shadow-sm text-gray-500">Time limit in seconds for this specific question (leave empty to use exam's default).</p>
                            @error('time_limit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('admin.questions.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

    @push('scripts')
    <script>
        let choiceCount = 2;

        function toggleChoicesSection() {
            const questionType = document.getElementById('question_type').value;
            const choicesSection = document.getElementById('choices-section');
            
            if (questionType === 'multiple_choice') {
                choicesSection.style.display = 'block';
            } else {
                choicesSection.style.display = 'none';
            }
        }

        function addChoice() {
            choiceCount++;
            const container = document.getElementById('choices-container');
            const choiceDiv = document.createElement('div');
            choiceDiv.className = 'choice-item flex items-center mb-2';
            choiceDiv.innerHTML = `
                <input type="text" 
                       name="choices[]" 
                       placeholder="Choice ${choiceCount}"
                       class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mr-2">
                <button type="button" onclick="removeChoice(this)" class="text-red-600 hover:text-red-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            `;
            container.appendChild(choiceDiv);
        }

        function removeChoice(button) {
            const choiceItems = document.querySelectorAll('.choice-item');
            if (choiceItems.length > 2) {
                button.parentElement.remove();
            }
        }

        // Initialize the form
        document.addEventListener('DOMContentLoaded', function() {
            toggleChoicesSection();
        });
    </script>
    @endpush
</x-app-layout>