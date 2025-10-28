<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Question Details') }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('super-admin.questions.edit', $question) }}" 
                   class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                    Edit Question
                </a>
                <a href="{{ route('super-admin.questions.index') }}" 
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Back to Questions
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Question Info -->
                        <div>
                            <h3 class="text-lg font-medium mb-4">Question Information</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Question ID</label>
                                    <p class="text-gray-900">{{ $question->id }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Question Type</label>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        {{ $question->question_type === 'multiple_choice' ? 'bg-blue-100 text-blue-800' : 
                                           ($question->question_type === 'true_false' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                        {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Difficulty Level</label>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        {{ $question->difficulty_level === 'easy' ? 'bg-green-100 text-green-800' : 
                                           ($question->difficulty_level === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($question->difficulty_level) }}
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Points</label>
                                    <p class="text-gray-900">{{ $question->points }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Status</label>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        {{ $question->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $question->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Created</label>
                                    <p class="text-gray-900">{{ $question->created_at ? $question->created_at->format('M j, Y g:i A') : 'N/A' }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                                    <p class="text-gray-900">{{ $question->updated_at ? $question->updated_at->format('M j, Y g:i A') : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Question Content -->
                        <div>
                            <h3 class="text-lg font-medium mb-4">Question Content</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text</label>
                                    <div class="p-4 bg-gray-50 rounded-lg">
                                        <p class="text-gray-900">{{ $question->question_text }}</p>
                                    </div>
                                </div>

                                @if($question->correct_answer)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Correct Answer</label>
                                        <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                                            <p class="text-green-900">{{ $question->correct_answer }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($question->explanation)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Explanation</label>
                                        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                                            <p class="text-blue-900">{{ $question->explanation }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Question Options (if multiple choice) -->
                    @if($question->question_type === 'multiple_choice' && $question->questionOptions && $question->questionOptions->count() > 0)
                        <div class="mt-8">
                            <h3 class="text-lg font-medium mb-4">Answer Options</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($question->questionOptions as $option)
                                    <div class="p-4 border rounded-lg {{ $option->is_correct ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">
                                        <div class="flex items-center justify-between">
                                            <span class="font-medium">Option {{ $option->option_label }}</span>
                                            @if($option->is_correct)
                                                <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                                    Correct
                                                </span>
                                            @endif
                                        </div>
                                        <p class="mt-2 text-gray-900">{{ $option->option_text }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>