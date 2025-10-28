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

                    <form method="POST" action="{{ route('super-admin.questions.update', $question) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Question Text -->
                            <div>
                                <label for="question_text" class="block text-sm font-medium text-gray-700">Question Text</label>
                                <textarea name="question_text" id="question_text" rows="4" 
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" 
                                        required>{{ old('question_text', $question->question_text) }}</textarea>
                            </div>

                            <!-- Question Type -->
                            <div>
                                <label for="question_type" class="block text-sm font-medium text-gray-700">Question Type</label>
                                <select name="question_type" id="question_type" 
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="multiple_choice" {{ old('question_type', $question->question_type) == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                    <option value="true_false" {{ old('question_type', $question->question_type) == 'true_false' ? 'selected' : '' }}>True/False</option>
                                    <option value="essay" {{ old('question_type', $question->question_type) == 'essay' ? 'selected' : '' }}>Essay</option>
                                </select>
                            </div>

                            <!-- Difficulty Level -->
                            <div>
                                <label for="difficulty_level" class="block text-sm font-medium text-gray-700">Difficulty Level</label>
                                <select name="difficulty_level" id="difficulty_level" 
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="easy" {{ old('difficulty_level', $question->difficulty_level) == 'easy' ? 'selected' : '' }}>Easy</option>
                                    <option value="medium" {{ old('difficulty_level', $question->difficulty_level) == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="hard" {{ old('difficulty_level', $question->difficulty_level) == 'hard' ? 'selected' : '' }}>Hard</option>
                                </select>
                            </div>

                            <!-- Points -->
                            <div>
                                <label for="points" class="block text-sm font-medium text-gray-700">Points</label>
                                <input type="number" name="points" id="points" 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" 
                                       value="{{ old('points', $question->points) }}" min="1" required>
                            </div>

                            <!-- Correct Answer -->
                            <div>
                                <label for="correct_answer" class="block text-sm font-medium text-gray-700">Correct Answer</label>
                                <textarea name="correct_answer" id="correct_answer" rows="2" 
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('correct_answer', $question->correct_answer) }}</textarea>
                            </div>

                            <!-- Status -->
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" 
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm" 
                                       value="1" {{ old('is_active', $question->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="ml-2 block text-sm text-gray-700">Active</label>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6 space-x-3">
                            <a href="{{ route('super-admin.questions.index') }}" 
                               class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Update Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>