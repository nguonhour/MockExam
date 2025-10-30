{{-- filepath: resources/views/super_admin/exams/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create New Exam') }}
            </h2>
            <a href="{{ route('super-admin.exams.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Back to Exams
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

                    <form action="{{ route('super-admin.exams.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Hierarchy Selection -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Exam Assignment</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                                        <option value="">Select University...</option>
                                        @foreach($universities as $university)
                                            <option value="{{ $university->id }}"
                                                {{ old('university_id') == $university->id ? 'selected' : '' }}>
                                                {{ $university->name }} ({{ $university->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Subject -->
                                <div>
                                    <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Subject <span class="text-red-500">*</span>
                                    </label>
                                    <select name="subject_id" id="subject_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Subject...</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}"
                                                {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }} ({{ $subject->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Level -->
                                <div>
                                    <label for="level" class="block text-sm font-medium text-gray-700 mb-2">
                                        Difficulty Level <span class="text-red-500">*</span>
                                    </label>
                                    <select name="level" id="level" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Level...</option>
                                        <option value="beginner" {{ old('level') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                                        <option value="intermediate" {{ old('level') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                        <option value="advanced" {{ old('level') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Exam Details -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Exam Details</h3>

                            <div class="grid grid-cols-1 gap-6">
                                <!-- Title -->
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                        Exam Title <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                        placeholder="e.g., Midterm Exam - Spring 2025"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>

                                <!-- Description -->
                                <div>
                                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                        Description
                                    </label>
                                    <textarea name="description" id="description" rows="3"
                                        placeholder="Provide a brief description of the exam..."
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <!-- Duration -->
                                    <div>
                                        <label for="duration" class="block text-sm font-medium text-gray-700 mb-2">
                                            Duration (minutes) <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="duration" id="duration" value="{{ old('duration', 60) }}"
                                            required min="1"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                    <!-- Total Questions -->
                                    <div>
                                        <label for="total_questions" class="block text-sm font-medium text-gray-700 mb-2">
                                            Total Questions <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="total_questions" id="total_questions"
                                            value="{{ old('total_questions', 10) }}" required min="1"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                    <!-- Total Marks -->
                                    <div>
                                        <label for="total_marks" class="block text-sm font-medium text-gray-700 mb-2">
                                            Total Marks <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="total_marks" id="total_marks"
                                            value="{{ old('total_marks', 100) }}" required min="1" step="0.5"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Passing Marks -->
                                    <div>
                                        <label for="passing_marks" class="block text-sm font-medium text-gray-700 mb-2">
                                            Passing Marks <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="passing_marks" id="passing_marks"
                                            value="{{ old('passing_marks', 50) }}" required min="1" step="0.5"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                    <!-- Negative Marking -->
                                    <div>
                                        <label for="negative_marking" class="block text-sm font-medium text-gray-700 mb-2">
                                            Negative Marking (per question)
                                        </label>
                                        <input type="number" name="negative_marking" id="negative_marking"
                                            value="{{ old('negative_marking', 0) }}" min="0" step="0.25"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Exam Settings -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Exam Settings</h3>

                            <div class="space-y-4">
                                <!-- Randomize Questions -->
                                <div class="flex items-center">
                                    <input type="checkbox" name="randomize_questions" id="randomize_questions" value="1"
                                        {{ old('randomize_questions') ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <label for="randomize_questions" class="ml-2 text-sm text-gray-700">
                                        Randomize question order for each student
                                    </label>
                                </div>

                                <!-- Show Results Immediately -->
                                <div class="flex items-center">
                                    <input type="checkbox" name="show_results_immediately" id="show_results_immediately"
                                        value="1" {{ old('show_results_immediately') ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <label for="show_results_immediately" class="ml-2 text-sm text-gray-700">
                                        Show results immediately after submission
                                    </label>
                                </div>

                                <!-- Allow Review -->
                                <div class="flex items-center">
                                    <input type="checkbox" name="allow_review" id="allow_review" value="1"
                                        {{ old('allow_review') ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <label for="allow_review" class="ml-2 text-sm text-gray-700">
                                        Allow students to review their answers
                                    </label>
                                </div>

                                <!-- Published -->
                                <div class="flex items-center">
                                    <input type="checkbox" name="is_published" id="is_published" value="1"
                                        {{ old('is_published') ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <label for="is_published" class="ml-2 text-sm text-gray-700">
                                        Publish exam (make visible to students)
                                    </label>
                                </div>

                                <!-- Active -->
                                <div class="flex items-center">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                                        {{ old('is_active', true) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <label for="is_active" class="ml-2 text-sm text-gray-700">
                                        Active (enabled for taking)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                            <a href="{{ route('super-admin.exams.index') }}"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-6 rounded-lg">
                                Cancel
                            </a>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                                Create Exam
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const countrySelect = document.getElementById('country');
                const universitySelect = document.getElementById('university_id');
                const subjectSelect = document.getElementById('subject_id');

                if (countrySelect) {
                    countrySelect.addEventListener('change', function() {
                        const country = this.value;
                        if (!country) {
                            universitySelect.innerHTML = '<option value="">Select University...</option>';
                            subjectSelect.innerHTML = '<option value="">Select Subject...</option>';
                            return;
                        }

                        fetch('/super-admin/api/universities/' + encodeURIComponent(country))
                            .then(function(response) {
                                return response.json();
                            })
                            .then(function(data) {
                                universitySelect.innerHTML = '<option value="">Select University...</option>';
                                data.forEach(function(university) {
                                    universitySelect.innerHTML += '<option value="' + university.id + '">' +
                                        university.name + ' (' + university.code + ')</option>';
                                });
                            });
                    });
                }

                if (universitySelect) {
                    universitySelect.addEventListener('change', function() {
                        const universityId = this.value;
                        if (!universityId) {
                            subjectSelect.innerHTML = '<option value="">Select Subject...</option>';
                            return;
                        }

                        fetch('/super-admin/api/subjects/' + universityId)
                            .then(function(response) {
                                return response.json();
                            })
                            .then(function(data) {
                                subjectSelect.innerHTML = '<option value="">Select Subject...</option>';
                                data.forEach(function(subject) {
                                    subjectSelect.innerHTML += '<option value="' + subject.id + '">' + subject
                                        .name + ' (' + subject.code + ')</option>';
                                });
                            });
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>