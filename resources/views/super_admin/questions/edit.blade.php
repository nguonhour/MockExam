{{-- filepath: resources/views/super_admin/questions/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Question') }}
            </h2>
            <a href="{{ route('super-admin.questions.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Back to Questions
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-6">Edit Question</h3>

                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('super-admin.questions.update', $question) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Hierarchy Selection -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">Question Assignment</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Country -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Country</label>
                                    <input type="text" value="{{ $question->country }}" readonly
                                        class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                </div>

                                <!-- University -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">University</label>
                                    <input type="text" value="{{ $question->university->name ?? 'N/A' }}" readonly
                                        class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                </div>

                                <!-- Subject -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                    <input type="text" value="{{ $question->subject->name ?? 'N/A' }}" readonly
                                        class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                </div>

                                <!-- Exam -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Exam</label>
                                    <input type="text" value="{{ $question->exam->title ?? 'Not Assigned' }}" readonly
                                        class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Question Text -->
                            <div>
                                <label for="question_text" class="block text-sm font-medium text-gray-700">Question Text
                                    <span class="text-red-500">*</span></label>
                                <textarea name="question_text" id="question_text" rows="4"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    required>{{ old('question_text', $question->question_text) }}</textarea>
                                @error('question_text')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Question Type -->
                            <div>
                                <label for="question_type" class="block text-sm font-medium text-gray-700">Question Type
                                    <span class="text-red-500">*</span></label>
                                <select name="question_type" id="question_type" onchange="toggleChoices()"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="multiple_choice" {{ old('question_type', $question->question_type) == 'multiple_choice' ? 'selected' : '' }}>Multiple
                                        Choice</option>
                                    <option value="true_false" {{ old('question_type', $question->question_type) == 'true_false' ? 'selected' : '' }}>True/False</option>
                                    <option value="essay" {{ old('question_type', $question->question_type) == 'essay' ? 'selected' : '' }}>Essay</option>
                                    <option value="fill_blank" {{ old('question_type', $question->question_type) == 'fill_blank' ? 'selected' : '' }}>Fill in the Blank
                                    </option>
                                </select>
                            </div>

                            <!-- Question Image (if exists) -->
                            @if($question->image_url)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                                    <img src="{{ Storage::url($question->image_url) }}" alt="Question Image"
                                        class="max-w-md h-auto rounded border">
                                </div>
                            @endif

                            <!-- Upload New Image -->
                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700">
                                    {{ $question->image_url ? 'Replace Image (Optional)' : 'Add Image (Optional)' }}
                                </label>
                                <input type="file" name="image" id="image" accept="image/*"
                                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="mt-1 text-xs text-gray-500">Max size: 2MB. Formats: JPG, PNG, GIF</p>
                            </div>

                            <!-- Options (for JSON array) -->
                            <div id="options-section">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options</label>
                                <div id="options-container">
                                    @php
                                        $options = old('options', $question->options ?? []);
                                        if (is_string($options)) {
                                            $options = json_decode($options, true) ?? [];
                                        }
                                    @endphp
                                    @for($i = 0; $i < 4; $i++)
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="font-semibold text-gray-600">{{ chr(65 + $i) }}.</span>
                                            <input type="text" name="options[]" value="{{ $options[$i] ?? '' }}"
                                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Option {{ chr(65 + $i) }}">
                                        </div>
                                    @endfor
                                </div>
                                <button type="button" onclick="addOption()"
                                    class="mt-2 text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    + Add Another Option
                                </button>
                            </div>

                            <!-- Correct Answer -->
                            <div>
                                <label for="correct_answer" class="block text-sm font-medium text-gray-700">Correct
                                    Answer <span class="text-red-500">*</span></label>
                                <input type="text" name="correct_answer" id="correct_answer"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    value="{{ old('correct_answer', $question->correct_answer) }}" required>
                                <p class="mt-1 text-xs text-gray-500">For MCQ: Enter the option text. For True/False:
                                    Enter "True" or "False"</p>
                                @error('correct_answer')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Explanation -->
                            <div>
                                <label for="explanation" class="block text-sm font-medium text-gray-700">Explanation
                                    (Optional)</label>
                                <textarea name="explanation" id="explanation" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('explanation', $question->explanation) }}</textarea>
                            </div>

                            <!-- Difficulty Level -->
                            <div>
                                <label for="difficulty_level" class="block text-sm font-medium text-gray-700">Difficulty
                                    Level (1-5) <span class="text-red-500">*</span></label>
                                <select name="difficulty_level" id="difficulty_level"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ old('difficulty_level', $question->difficulty_level) == $i ? 'selected' : '' }}>
                                            {{ $i }} - {{ ['Very Easy', 'Easy', 'Medium', 'Hard', 'Very Hard'][$i - 1] }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Marks -->
                            <div>
                                <label for="marks" class="block text-sm font-medium text-gray-700">Marks <span
                                        class="text-red-500">*</span></label>
                                <input type="number" name="marks" id="marks" step="0.5" min="0"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    value="{{ old('marks', $question->marks) }}" required>
                                @error('marks')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-blue-500"
                                    value="1" {{ old('is_active', $question->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="ml-2 block text-sm text-gray-700">Active (visible to
                                    students)</label>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6 space-x-3">
                            <a href="{{ route('super-admin.questions.index') }}"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Cancel
                            </a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Update Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let optionCount = 4;
        const optionLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        function toggleChoices() {
            const questionType = document.getElementById('question_type').value;
            const optionsSection = document.getElementById('options-section');
            const correctAnswerInput = document.getElementById('correct_answer');

            if (questionType === 'multiple_choice') {
                optionsSection.style.display = 'block';
                correctAnswerInput.placeholder = 'Enter the option text or letter (A, B, C, etc.)';
            } else if (questionType === 'true_false') {
                optionsSection.style.display = 'none';
                correctAnswerInput.placeholder = 'Enter "True" or "False"';
            } else {
                optionsSection.style.display = 'none';
                correctAnswerInput.placeholder = 'Enter the correct answer';
            }
        }

        function addOption() {
            if (optionCount >= optionLabels.length) return;

            const container = document.getElementById('options-container');
            const optionDiv = document.createElement('div');
            optionDiv.className = 'flex items-center gap-2 mb-2';
            optionDiv.innerHTML = '<span class="font-semibold text-gray-600">' + optionLabels[optionCount] + '.</span>' +
                '<input type="text" name="options[]" placeholder="Option ' + optionLabels[optionCount] + '" ' +
                'class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">' +
                '<button type="button" onclick="removeOption(this)" class="text-red-600 hover:text-red-800 text-sm">Remove</button>';
            container.appendChild(optionDiv);
            optionCount++;
        }

        function removeOption(button) {
            button.parentElement.remove();
            optionCount--;
        }

        document.addEventListener('DOMContentLoaded', function () {
            toggleChoices();
        });
    </script>
</x-app-layout>