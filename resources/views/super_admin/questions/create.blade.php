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
                                    </select>
                                </div>

                                <!-- Subject -->
                                <div>
                                    <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Subject <span class="text-red-500">*</span>
                                    </label>
                                    <select name="subject_id" id="subject_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select University First...</option>
                                    </select>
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
                                    <select name="question_type" id="question_type" required onchange="toggleChoices()"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select type...</option>
                                        <option value="multiple_choice" {{ old('question_type') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                        <option value="true_false" {{ old('question_type') == 'true_false' ? 'selected' : '' }}>True/False</option>
                                        <option value="essay" {{ old('question_type') == 'essay' ? 'selected' : '' }}>
                                            Essay</option>
                                        <option value="fill_blank" {{ old('question_type') == 'fill_blank' ? 'selected' : '' }}>Fill in the Blank</option>
                                    </select>
                                </div>

                                <!-- Difficulty -->
                                <div>
                                    <label for="difficulty_level" class="block text-sm font-medium text-gray-700 mb-2">
                                        Difficulty Level (1-5) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="difficulty_level" id="difficulty_level" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select difficulty...</option>
                                        @for($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}" {{ old('difficulty_level') == $i ? 'selected' : '' }}>
                                                {{ $i }} -
                                                {{ ['Very Easy', 'Easy', 'Medium', 'Hard', 'Very Hard'][$i - 1] }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Marks -->
                                <div class="md:col-span-2">
                                    <label for="marks" class="block text-sm font-medium text-gray-700 mb-2">
                                        Marks <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="marks" id="marks" step="0.5" min="0"
                                        value="{{ old('marks', 1) }}" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <!-- Question Content -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Question Content</h3>

                            <!-- Question Text -->
                            <div class="mb-6">
                                <label for="question_text" class="block text-sm font-medium text-gray-700 mb-2">
                                    Question <span class="text-red-500">*</span>
                                </label>
                                <textarea name="question_text" id="question_text" rows="4" required
                                    placeholder="Enter your question here..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('question_text') }}</textarea>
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
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Answer Options <span class="text-red-500">*</span>
                                </label>
                                <div id="options-container">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="font-semibold text-gray-600">A.</span>
                                        <input type="text" name="options[]" placeholder="Enter option A"
                                            class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="font-semibold text-gray-600">B.</span>
                                        <input type="text" name="options[]" placeholder="Enter option B"
                                            class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                                <button type="button" onclick="addOption()"
                                    class="mt-2 text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    + Add Another Option
                                </button>
                            </div>

                            <!-- Correct Answer -->
                            <div class="mt-6">
                                <label for="correct_answer" class="block text-sm font-medium text-gray-700 mb-2">
                                    Correct Answer <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="correct_answer" id="correct_answer"
                                    value="{{ old('correct_answer') }}" required placeholder="Enter the correct answer"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <p class="mt-1 text-xs text-gray-500">
                                    For multiple choice: Enter the option text or letter (A, B, C, etc.). For
                                    True/False: Enter "True" or "False"
                                </p>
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

    @push('scripts')
        <script>
            let optionCount = 2;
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
                    '<input type="text" name="options[]" placeholder="Enter option ' + optionLabels[optionCount] + '" ' +
                    'class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">' +
                    '<button type="button" onclick="removeOption(this)" class="text-red-600 hover:text-red-800 text-sm">Remove</button>';
                container.appendChild(optionDiv);
                optionCount++;
            }

            function removeOption(button) {
                button.parentElement.remove();
                optionCount--;
                const container = document.getElementById('options-container');
                const allOptions = container.querySelectorAll('div');
                allOptions.forEach(function (div, index) {
                    const span = div.querySelector('span');
                    if (span) {
                        span.textContent = optionLabels[index] + '.';
                    }
                    const input = div.querySelector('input');
                    if (input) {
                        input.placeholder = 'Enter option ' + optionLabels[index];
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function () {
                toggleChoices();

                const countrySelect = document.getElementById('country');
                const universitySelect = document.getElementById('university_id');
                const subjectSelect = document.getElementById('subject_id');

                if (countrySelect) {
                    countrySelect.addEventListener('change', function () {
                        const country = this.value;
                        universitySelect.innerHTML = '<option value="">Loading...</option>';
                        subjectSelect.innerHTML = '<option value="">Select University First...</option>';

                        if (!country) {
                            universitySelect.innerHTML = '<option value="">Select Country First...</option>';
                            return;
                        }

                        fetch('/super-admin/api/universities/' + encodeURIComponent(country))
                            .then(function (response) {
                                if (!response.ok) throw new Error('Network response was not ok');
                                return response.json();
                            })
                            .then(function (data) {
                                universitySelect.innerHTML = '<option value="">Select University...</option>';
                                data.forEach(function (university) {
                                    universitySelect.innerHTML += '<option value="' + university.id + '">' +
                                        university.name + ' (' + university.code + ')</option>';
                                });
                            })
                            .catch(function (error) {
                                console.error('Error:', error);
                                universitySelect.innerHTML = '<option value="">Error loading universities</option>';
                            });
                    });
                }

                if (universitySelect) {
                    universitySelect.addEventListener('change', function () {
                        const universityId = this.value;
                        subjectSelect.innerHTML = '<option value="">Loading...</option>';

                        if (!universityId) {
                            subjectSelect.innerHTML = '<option value="">Select University First...</option>';
                            return;
                        }

                        fetch('/super-admin/api/subjects/' + universityId)
                            .then(function (response) {
                                if (!response.ok) throw new Error('Network response was not ok');
                                return response.json();
                            })
                            .then(function (data) {
                                subjectSelect.innerHTML = '<option value="">Select Subject...</option>';
                                data.forEach(function (subject) {
                                    subjectSelect.innerHTML += '<option value="' + subject.id + '">' +
                                        subject.name + ' (' + subject.code + ')</option>';
                                });
                            })
                            .catch(function (error) {
                                console.error('Error:', error);
                                subjectSelect.innerHTML = '<option value="">Error loading subjects</option>';
                            });
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>