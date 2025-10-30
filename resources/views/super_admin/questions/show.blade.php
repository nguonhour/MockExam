{{-- filepath: resources/views/super_admin/questions/show.blade.php --}}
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
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left Column: Question Info -->
                        <div>
                            <h3 class="text-lg font-medium mb-4 border-b pb-2">Question Information</h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Question ID</label>
                                    <p class="text-gray-900 font-mono">#{{ $question->id }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Country</label>
                                    <p class="text-gray-900">{{ $question->country }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">University</label>
                                    <p class="text-gray-900">{{ $question->university->name ?? 'N/A' }}
                                        ({{ $question->university->code ?? 'N/A' }})</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Subject</label>
                                    <p class="text-gray-900">{{ $question->subject->name ?? 'N/A' }}
                                        ({{ $question->subject->code ?? 'N/A' }})</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Exam</label>
                                    <p class="text-gray-900">{{ $question->exam->title ?? 'Not Assigned' }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Question Type</label>
                                    <span
                                        class="px-3 py-1 text-xs font-medium rounded-full
                                        {{ $question->question_type === 'multiple_choice' ? 'bg-blue-100 text-blue-800' :
    ($question->question_type === 'true_false' ? 'bg-green-100 text-green-800' :
        ($question->question_type === 'essay' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800')) }}">
                                        {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Difficulty Level</label>
                                    <div class="flex items-center gap-2">
                                        @php
                                            $difficultyLevel = (int) $question->difficulty_level;
                                            $difficultyLabels = ['Very Easy', 'Easy', 'Medium', 'Hard', 'Very Hard'];
                                            $difficultyLabel = $difficultyLabels[$difficultyLevel - 1] ?? 'Unknown';
                                        @endphp
                                        <span
                                            class="px-3 py-1 text-xs font-medium rounded-full
                                            {{ $difficultyLevel <= 2 ? 'bg-green-100 text-green-800' :
    ($difficultyLevel == 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            Level {{ $difficultyLevel }}/5
                                        </span>
                                        <span class="text-sm text-gray-600">
                                            ({{ $difficultyLabel }})
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Marks</label>
                                    <p class="text-gray-900 text-lg font-semibold">{{ $question->marks }} marks</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Status</label>
                                    <span
                                        class="px-3 py-1 text-xs font-medium rounded-full
                                        {{ $question->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $question->is_active ? '✓ Active' : '✗ Inactive' }}
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Created</label>
                                    <p class="text-gray-900">{{ $question->created_at->format('M j, Y g:i A') }}</p>
                                    <p class="text-sm text-gray-500">{{ $question->created_at->diffForHumans() }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                                    <p class="text-gray-900">{{ $question->updated_at->format('M j, Y g:i A') }}</p>
                                    <p class="text-sm text-gray-500">{{ $question->updated_at->diffForHumans() }}</p>
                                </div>

                                @if($question->created_by)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Created By</label>
                                        <p class="text-gray-900">
                                            @if($question->creator)
                                                {{ $question->creator->name }}
                                            @else
                                                User ID: {{ $question->created_by }}
                                            @endif
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Right Column: Question Content -->
                        <div>
                            <h3 class="text-lg font-medium mb-4 border-b pb-2">Question Content</h3>

                            <div class="space-y-4">
                                <!-- Question Text -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Question</label>
                                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                        <p class="text-gray-900 whitespace-pre-line">{{ $question->question_text }}</p>
                                    </div>
                                </div>

                                <!-- Question Image -->
                                @if($question->image_url)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Question Image</label>
                                        <img src="{{ asset('storage/image_question/' . $question->image_url) }}"
                                            alt="Question Image" class="max-w-full h-auto rounded-lg border border-gray-300"
                                            onerror="this.src='{{ asset('images/placeholder.png') }}'; this.alt='Image not found';">
                                    </div>
                                @endif

                                <!-- Answer Options -->
                                @php
                                    $options = $question->options;
                                    if (is_string($options)) {
                                        $options = json_decode($options, true);
                                    }
                                @endphp

                                @if($options && is_array($options) && count($options) > 0)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options</label>
                                        <div class="space-y-2">
                                            @foreach($options as $index => $option)
                                                @if($option)
                                                    <div
                                                        class="p-3 rounded-lg border 
                                                                    {{ $option === $question->correct_answer ? 'bg-green-50 border-green-300' : 'bg-gray-50 border-gray-200' }}">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center gap-2">
                                                                <span
                                                                    class="font-semibold text-gray-700">{{ chr(65 + $index) }}.</span>
                                                                <span class="text-gray-900">{{ $option }}</span>
                                                            </div>
                                                            @if($option === $question->correct_answer)
                                                                <span
                                                                    class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full flex items-center gap-1">
                                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd"
                                                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                            clip-rule="evenodd" />
                                                                    </svg>
                                                                    Correct
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <!-- Correct Answer (for non-MCQ) -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Correct Answer</label>
                                        <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                                            <p class="text-green-900 font-medium">{{ $question->correct_answer }}</p>
                                        </div>
                                    </div>
                                @endif

                                <!-- Explanation -->
                                @if($question->explanation)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Explanation</label>
                                        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                                            <p class="text-blue-900 whitespace-pre-line">{{ $question->explanation }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end gap-3">
                        <form action="{{ route('super-admin.questions.destroy', $question) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this question? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                Delete Question
                            </button>
                        </form>
                        <a href="{{ route('super-admin.questions.edit', $question) }}"
                            class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                            Edit Question
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>