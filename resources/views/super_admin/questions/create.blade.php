<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Create New Question</h2>
                            <p class="text-gray-600 mt-1">Add a new question to the question bank</p>
                        </div>
                        <a href="{{ route('super-admin.questions.index') }}" 
                           class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Questions
                        </a>
                    </div>

                    <form action="{{ route('super-admin.questions.store') }}" method="POST" class="space-y-6" id="questionForm">
                        @csrf

                        <!-- Basic Information -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Category -->
                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Category <span class="text-red-500">*</span>
                                    </label>
                                    <select name="category_id" id="category_id" required 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Choose a category...</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Exam -->
                                <div>
                                    <label for="exam_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Exam <span class="text-red-500">*</span>
                                    </label>
                                    <select name="exam_id" id="exam_id" required 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Choose an exam...</option>
                                        @foreach($exams as $exam)
                                            <option value="{{ $exam->id }}" {{ old('exam_id') == $exam->id ? 'selected' : '' }}>
                                                {{ $exam->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('exam_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Question Type -->
                                <div>
                                    <label for="question_type" class="block text-sm font-medium text-gray-700 mb-2">
                                        Question Type <span class="text-red-500">*</span>
                                    </label>
                                    <select name="question_type" id="question_type" required onchange="toggleChoices()"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select type...</option>
                                        <option value="multiple_choice" {{ old('question_type') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                        <option value="true_false" {{ old('question_type') == 'true_false' ? 'selected' : '' }}>True/False</option>
                                        <option value="short_answer" {{ old('question_type') == 'short_answer' ? 'selected' : '' }}>Short Answer</option>
                                    </select>
                                    @error('question_type')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Difficulty -->
                                <div>
                                    <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-2">
                                        Difficulty <span class="text-red-500">*</span>
                                    </label>
                                    <select name="difficulty" id="difficulty" required
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select difficulty...</option>
                                        <option value="easy" {{ old('difficulty') == 'easy' ? 'selected' : '' }}>Easy</option>
                                        <option value="medium" {{ old('difficulty') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="hard" {{ old('difficulty') == 'hard' ? 'selected' : '' }}>Hard</option>
                                    </select>
                                    @error('difficulty')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Points -->
                                <div class="md:col-span-2">
                                    <label for="points" class="block text-sm font-medium text-gray-700 mb-2">
                                        Points <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="points" id="points" 
                                           value="{{ old('points', 1) }}" min="1" required
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('points')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Question Content -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Question Content</h3>
                            
                            <!-- Question Text -->
                            <div class="mb-6">
                                <label for="question_text" class="block text-sm font-medium text-gray-700 mb-2">
                                    Question <span class="text-red-500">*</span>
                                </label>
                                <textarea name="question_text" id="question_text" rows="4" required
                                          placeholder="Enter your question here..."
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('question_text') }}</textarea>
                                @error('question_text')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Multiple Choice Options -->
                            <div id="choices-section" style="display: none;">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Answer Choices <span class="text-red-500">*</span>
                                </label>
                                <div id="choices-container">
                                    <div class="choice-item flex items-center mb-2">
                                        <span class="w-8 text-sm font-medium text-gray-600">A.</span>
                                        <input type="text" name="choices[]" placeholder="Enter choice A"
                                               class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div class="choice-item flex items-center mb-2">
                                        <span class="w-8 text-sm font-medium text-gray-600">B.</span>
                                        <input type="text" name="choices[]" placeholder="Enter choice B"
                                               class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                                <button type="button" onclick="addChoice()" 
                                        class="mt-2 text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    + Add Another Choice
                                </button>
                            </div>

                            <!-- Correct Answer -->
                            <div class="mt-6">
                                <label for="correct_answer" class="block text-sm font-medium text-gray-700 mb-2">
                                    Correct Answer <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="correct_answer" id="correct_answer" 
                                       value="{{ old('correct_answer') }}" required
                                       placeholder="Enter the correct answer"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <p class="mt-1 text-xs text-gray-500">
                                    For multiple choice: Enter the letter (A, B, C, etc.). For True/False: Enter "True" or "False"
                                </p>
                                @error('correct_answer')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Explanation -->
                            <div class="mt-6">
                                <label for="explanation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Explanation (Optional)
                                </label>
                                <textarea name="explanation" id="explanation" rows="3"
                                          placeholder="Provide an explanation for the correct answer..."
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('explanation') }}</textarea>
                                @error('explanation')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                            <a href="{{ route('super-admin.questions.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-6 rounded-lg">
                                Cancel
                            </a>
                            <button type="submit" 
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
        let choiceCount = 2;
        const choiceLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        function toggleChoices() {
            const questionType = document.getElementById('question_type').value;
            const choicesSection = document.getElementById('choices-section');
            const correctAnswerInput = document.getElementById('correct_answer');
            
            if (questionType === 'multiple_choice') {
                choicesSection.style.display = 'block';
                correctAnswerInput.placeholder = 'Enter the letter (A, B, C, etc.)';
            } else {
                choicesSection.style.display = 'none';
                if (questionType === 'true_false') {
                    correctAnswerInput.placeholder = 'Enter "True" or "False"';
                } else {
                    correctAnswerInput.placeholder = 'Enter the correct answer';
                }
            }
        }

        function addChoice() {
            if (choiceCount >= choiceLabels.length) return;
            
            const container = document.getElementById('choices-container');
            const choiceDiv = document.createElement('div');
            choiceDiv.className = 'choice-item flex items-center mb-2';
            choiceDiv.innerHTML = `
                <span class="w-8 text-sm font-medium text-gray-600">${choiceLabels[choiceCount]}.</span>
                <input type="text" name="choices[]" placeholder="Enter choice ${choiceLabels[choiceCount]}"
                       class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <button type="button" onclick="removeChoice(this)" 
                        class="ml-2 text-red-600 hover:text-red-800 text-sm">Remove</button>
            `;
            container.appendChild(choiceDiv);
            choiceCount++;
        }

        function removeChoice(button) {
            button.parentElement.remove();
            choiceCount--;
            // Re-label remaining choices
            const choices = document.querySelectorAll('.choice-item span');
            choices.forEach((span, index) => {
                span.textContent = choiceLabels[index] + '.';
            });
        }

        // Initialize form based on old input
        document.addEventListener('DOMContentLoaded', function() {
            toggleChoices();
        });
    </script>
</x-app-layout>