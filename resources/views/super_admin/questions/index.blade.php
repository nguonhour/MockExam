{{-- <app-layout> --}}
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Questions') }}
        </h2>
        <a href="{{ route('super-admin.questions.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Create New Question
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('super-admin.questions.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                <select name="country" id="country" class="w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">All Countries</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->code }}" {{ request('country')==$country->code ?
                                        'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">University</label>
                                <select name="university" id="university"
                                    class="w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">All Universities</option>
                                    @foreach($universities as $university)
                                    <option value="{{ $university->id }}" {{ request('university')==$university->id ?
                                        'selected' : '' }}>
                                        {{ $university->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                                <select name="subject" id="subject" class="w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">All Subjects</option>
                                    @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ request('subject')==$subject->id ? 'selected'
                                        : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Exam</label>
                                <select name="exam" id="exam" class="w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">All Exams</option>
                                    @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}" {{ request('exam')==$exam->id ? 'selected' : '' }}>
                                        {{ $exam->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Filter
                            </button>
                            <a href="{{ route('super-admin.questions.index') }}"
                                class="ml-2 px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-gray-500 text-center py-8">Questions ({{ $questions->total() }})</h3>
                    @if ($questions->isEmpty())
                    <p class="text-center text-gray-500 py-6">No questions found.</p>
                    @else
                    @foreach ($questions as $question)
                    <div class="border-b border-gray-200 py-4 rounded-lg hover:bg-gray-50 px-4 mb-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2 py-1 rounded">
                                    {{ $question->university->code ?? 'N/A' }} -
                                    {{ $question->subject->code ?? 'N/A' }} -
                                    {{ Str::limit($question->question_type, 100) }}
                                </span>
                                <p class="mt-2 text-gray-800">{{ Str::limit($question->question_text, 150) }}</p>
                                <div class="mt-2">
                                    <span class="text-sm text-gray-600">Difficulty: {{
                                        ucfirst($question->difficulty_level) }}</span>
                                    <span class="text-sm text-gray-600">Created At: {{ $question->created_at->format('d
                                        M Y') }}</span>
                                </div>
                                <div class="mt-2">
                                    <a href="{{ route('super-admin.questions.edit', $question) }}"
                                        class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                                    <form action="{{ route('super-admin.questions.destroy', $question) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Are you sure you want to delete this question?');">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                                <div class="mt-2">
                                    <span class="text-sm text-gray-600">Tags:
                                        @foreach($question->tags as $tag)
                                        <span
                                            class="inline-block bg-gray-200 text-gray-800 text-xs px-2 py-1 rounded mr-1">
                                            {{ $tag->name }}
                                        </span>
                                        @endforeach
                                    </span>
                                </div>
                                <div class="mt-2"></div>
                                <span class="text-sm text-gray-600">Exam: {{ $question->exam->name ?? 'N/A' }}</span>
                            </div>
                            <div class="mt-2">
                                <span class="text-sm text-gray-600">Created By: {{ $question->created_by->name ?? 'N/A'
                                    }}</span>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
                @livewire('super-admin.questions-table')
                @endif
            </div>
        </div>
    </div>
    </div> --}}
    {{--
</app-layout> --}}
{{-- filepath: resources/views/super_admin/questions/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Questions') }}
            </h2>
            <a href="{{ route('super-admin.questions.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + Create New Question
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Total Questions</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total_questions'] ?? 0 }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Active Questions</div>
                    <div class="text-2xl font-bold text-green-600">{{ $stats['active_questions'] ?? 0 }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Inactive Questions</div>
                    <div class="text-2xl font-bold text-red-600">{{ $stats['inactive_questions'] ?? 0 }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">This Week</div>
                    <div class="text-2xl font-bold text-blue-600">{{ $stats['this_week_questions'] ?? 0 }}</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('super-admin.questions.index') }}" id="filterForm">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">

                            <!-- Country Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                <select name="country" id="country"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">All Countries</option>
                                    @foreach($universities->pluck('country')->unique()->sort() as $country)
                                        <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>
                                            {{ $country }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- University Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">University</label>
                                <select name="university_id" id="university_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">All Universities</option>
                                    @foreach($universities as $university)
                                        <option value="{{ $university->id }}" {{ request('university_id') == $university->id ? 'selected' : '' }}>
                                            {{ $university->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Subject Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                                <select name="subject_id" id="subject_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">All Subjects</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->name }} ({{ $subject->code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Exam Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Exam</label>
                                <select name="exam_id" id="exam_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">All Exams</option>
                                    @foreach($exams as $exam)
                                        <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                                            {{ $exam->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Question Type Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Question Type</label>
                                <select name="question_type"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">All Types</option>
                                    <option value="multiple_choice" {{ request('question_type') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                    <option value="true_false" {{ request('question_type') == 'true_false' ? 'selected' : '' }}>True/False</option>
                                    <option value="short_answer" {{ request('question_type') == 'short_answer' ? 'selected' : '' }}>Short Answer</option>
                                    <option value="essay" {{ request('question_type') == 'essay' ? 'selected' : '' }}>
                                        Essay</option>
                                    <option value="fill_blank" {{ request('question_type') == 'fill_blank' ? 'selected' : '' }}>Fill in the Blank</option>
                                </select>
                            </div>

                            <!-- Difficulty Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Difficulty</label>
                                <select name="difficulty_level"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">All Levels</option>
                                    <option value="easy" {{ request('difficulty_level') == 'easy' ? 'selected' : '' }}>
                                        Easy</option>
                                    <option value="medium" {{ request('difficulty_level') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="hard" {{ request('difficulty_level') == 'hard' ? 'selected' : '' }}>
                                        Hard</option>
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">All Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                        Inactive</option>
                                </select>
                            </div>

                            <!-- Search -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Search questions..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                Showing {{ $questions->count() }} of {{ $questions->total() }} questions
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('super-admin.questions.index') }}"
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                    Clear Filters
                                </a>
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Apply Filters
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Bulk Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4 flex items-center gap-4">
                    <button type="button" id="selectAllBtn"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                        Select All
                    </button>
                    <form method="POST" action="{{ route('super-admin.questions.bulk-action') }}" id="bulkActionForm"
                        class="flex gap-2">
                        @csrf
                        <input type="hidden" name="question_ids" id="bulkQuestionIds">
                        <select name="action" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Bulk Actions --</option>
                            <option value="activate">Activate Selected</option>
                            <option value="deactivate">Deactivate Selected</option>
                            <option value="delete">Delete Selected</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                            onclick="return confirm('Are you sure you want to perform this action?')">
                            Apply
                        </button>
                    </form>
                    <span class="text-sm text-gray-600" id="selectedCount">0 selected</span>
                </div>
            </div>

            <!-- Questions List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($questions->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No questions found</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new question.</p>
                            <div class="mt-6">
                                <a href="{{ route('super-admin.questions.create') }}"
                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Create Question
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($questions as $question)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                    <div class="flex items-start gap-4">
                                        <!-- Checkbox -->
                                        <input type="checkbox" class="question-checkbox mt-1" value="{{ $question->id }}">

                                        <!-- Question Content -->
                                        <div class="flex-1">
                                            <!-- Badges -->
                                            <div class="flex items-center gap-2 mb-2 flex-wrap">
                                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">
                                                    {{ $question->subject->university->code ?? 'N/A' }}
                                                </span>
                                                <span
                                                    class="bg-purple-100 text-purple-800 text-xs font-semibold px-2 py-1 rounded">
                                                    {{ $question->subject->code ?? 'N/A' }}
                                                </span>
                                                <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2 py-1 rounded">
                                                    {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}
                                                </span>
                                                <span
                                                    class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded">
                                                    {{ ucfirst($question->difficulty_level) }}
                                                </span>
                                                <span
                                                    class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">
                                                    {{ $question->points }} points
                                                </span>
                                                @if($question->is_active)
                                                    <span
                                                        class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">✓
                                                        Active</span>
                                                @else
                                                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">✗
                                                        Inactive</span>
                                                @endif
                                            </div>

                                            <!-- Question Title -->
                                            <h4 class="text-lg font-semibold text-gray-900 mb-1">{{ $question->title }}</h4>

                                            <!-- Question Description -->
                                            <p class="text-gray-700 mb-2">{{ Str::limit($question->description, 200) }}</p>

                                            <!-- Meta Info -->
                                            <div class="text-sm text-gray-600">
                                                <strong>University:</strong> {{ $question->subject->university->name ?? 'N/A' }}
                                                <strong>Subject:</strong> {{ $question->subject->name ?? 'N/A' }} |
                                                <strong>Exam:</strong> {{ $question->exam->title ?? 'Not assigned' }}
                                            </div>

                                            <!-- Options Count -->
                                            {{-- @if($question->options->count() > 0)
                                                <div class="mt-2 text-sm text-gray-600">
                                                    <strong>Options:</strong> {{ $question->options->count() }}
                                                    @if($question->question_type === 'multiple_choice')
                                                        (Correct:
                                                        {{ $question->options->where('is_correct', true)->first()->option_text ?? 'N/A' }})
                                                    @endif
                                                </div>
                                            @endif --}}

                                            @if($question->choices && is_array($question->choices) && count($question->choices) > 0)
                                                <div class="mt-2 text-sm text-gray-600">
                                                    <strong>Choices:</strong> {{ count($question->choices) }} options
                                                    @if($question->question_type === 'multiple_choice')
                                                        | <strong>Correct:</strong> {{ $question->correct_answer }}
                                                    @endif
                                                </div>
                                                <div class="mt-2 flex flex-wrap gap-2">
                                                    @foreach($question->choices as $index => $choice)
                                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs 
                                                            {{ $choice === $question->correct_answer ? 'bg-green-100 text-green-800 font-semibold' : 'bg-gray-100 text-gray-700' }}">
                                                            {{ chr(65 + $index) }}. {{ $choice }}
                                                            @if($choice === $question->correct_answer)
                                                                <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                                </svg>
                                                            @endif
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif

                                            <!-- Created At -->
                                            <div class="mt-2 text-xs text-gray-500">
                                                Created {{ $question->created_at->diffForHumans() }} by
                                                {{ $question->creator->name ?? 'System' }}
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('super-admin.questions.show', $question) }}"
                                                class="text-gray-600 hover:text-gray-800" title="View">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                            </a>
                                            <a href="{{ route('super-admin.questions.edit', $question) }}"
                                                class="text-blue-600 hover:text-blue-800" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </a>
                                            <form action="{{ route('super-admin.questions.destroy', $question) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this question?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $questions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Bulk selection functionality
                const selectAllBtn = document.getElementById('selectAllBtn');
                const checkboxes = document.querySelectorAll('.question-checkbox');
                const selectedCount = document.getElementById('selectedCount');
                const bulkQuestionIds = document.getElementById('bulkQuestionIds');
                const bulkActionForm = document.getElementById('bulkActionForm');

                function updateSelectedCount() {
                    const checked = Array.from(checkboxes).filter(cb => cb.checked);
                    selectedCount.textContent = `${checked.length} selected`;
                    bulkQuestionIds.value = checked.map(cb => cb.value).join(',');
                }

                selectAllBtn.addEventListener('click', function () {
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    checkboxes.forEach(cb => cb.checked = !allChecked);
                    this.textContent = allChecked ? 'Select All' : 'Deselect All';
                    updateSelectedCount();
                });

                checkboxes.forEach(cb => {
                    cb.addEventListener('change', updateSelectedCount);
                });

                bulkActionForm.addEventListener('submit', function (e) {
                    if (!bulkQuestionIds.value) {
                        e.preventDefault();
                        alert('Please select at least one question');
                    }
                });

                // Cascading dropdowns
                const countrySelect = document.getElementById('country');
                const universitySelect = document.getElementById('university_id');
                const subjectSelect = document.getElementById('subject_id');
                const examSelect = document.getElementById('exam_id');

                if (countrySelect) {
                    countrySelect.addEventListener('change', function () {
                        const country = this.value;
                        if (!country) {
                            universitySelect.innerHTML = '<option value="">All Universities</option>';
                            return;
                        }

                        fetch(`/super-admin/api/universities/${country}`)
                            .then(response => response.json())
                            .then(data => {
                                universitySelect.innerHTML = '<option value="">All Universities</option>';
                                data.forEach(university => {
                                    universitySelect.innerHTML += `<option value="${university.id}">${university.name} (${university.code})</option>`;
                                });
                            });
                    });
                }

                if (universitySelect) {
                    universitySelect.addEventListener('change', function () {
                        const universityId = this.value;
                        if (!universityId) {
                            subjectSelect.innerHTML = '<option value="">All Subjects</option>';
                            return;
                        }

                        fetch(`/super-admin/api/subjects/${universityId}`)
                            .then(response => response.json())
                            .then(data => {
                                subjectSelect.innerHTML = '<option value="">All Subjects</option>';
                                data.forEach(subject => {
                                    subjectSelect.innerHTML += `<option value="${subject.id}">${subject.name} (${subject.code})</option>`;
                                });
                            });
                    });
                }

                if (subjectSelect) {
                    subjectSelect.addEventListener('change', function () {
                        const subjectId = this.value;
                        if (!subjectId) {
                            examSelect.innerHTML = '<option value="">All Exams</option>';
                            return;
                        }

                        fetch(`/super-admin/api/exams/${subjectId}`)
                            .then(response => response.json())
                            .then(data => {
                                examSelect.innerHTML = '<option value="">All Exams</option>';
                                data.forEach(exam => {
                                    examSelect.innerHTML += `<option value="${exam.id}">${exam.title} (${exam.level})</option>`;
                                });
                            });
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>