<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Available Exams') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('user.exams.index') }}" class="flex flex-wrap gap-4 items-end">
                        <div class="flex-1 min-w-64">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search Exams</label>
                            <input type="text" 
                                   id="search" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Search exams..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        
                        <div class="min-w-48">
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select id="category_id" 
                                    name="category_id" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="min-w-32">
                            <label for="level" class="block text-sm font-medium text-gray-700 mb-1">Level</label>
                            <select id="level" 
                                    name="level" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Levels</option>
                                <option value="basic" {{ request('level') == 'basic' ? 'selected' : '' }}>Basic</option>
                                <option value="mid" {{ request('level') == 'mid' ? 'selected' : '' }}>Intermediate</option>
                                <option value="advanced" {{ request('level') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                            </select>
                        </div>
                        
                        <div class="flex gap-2">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-search mr-2"></i>Search
                            </button>
                            <a href="{{ route('user.exams.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition duration-200">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Exams Grid -->
            @if($exams->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($exams as $exam)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-300">
                            <div class="p-6">
                                <!-- Category Badge -->
                                <div class="flex justify-between items-start mb-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        {{ $exam->category->name }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                        {{ $exam->level === 'basic' ? 'bg-green-100 text-green-800' : 
                                           ($exam->level === 'mid' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($exam->level) }}
                                    </span>
                                </div>

                                <!-- Exam Title and Description -->
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $exam->title }}</h3>
                                <p class="text-gray-600 mb-4">{{ Str::limit($exam->description, 120) }}</p>

                                <!-- Exam Stats -->
                                <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-clock mr-2 text-blue-500"></i>
                                        <span>{{ $exam->duration_minutes }} minutes</span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-question-circle mr-2 text-green-500"></i>
                                        <span>{{ $exam->questions->count() }} questions</span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-trophy mr-2 text-yellow-500"></i>
                                        <span>{{ $exam->passing_score }}% to pass</span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-redo mr-2 text-purple-500"></i>
                                        <span>{{ $exam->max_attempts ?? 'Unlimited' }} attempts</span>
                                    </div>
                                </div>

                                <!-- User Attempts Info -->
                                @auth
                                    @if(isset($userAttempts[$exam->id]))
                                        <div class="bg-gray-50 p-3 rounded-lg mb-4">
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-gray-600">Your attempts:</span>
                                                <span class="font-semibold">{{ $userAttempts[$exam->id] }}</span>
                                            </div>
                                            @if($exam->max_attempts && $userAttempts[$exam->id] >= $exam->max_attempts)
                                                <p class="text-red-600 text-xs mt-1">Maximum attempts reached</p>
                                            @endif
                                        </div>
                                    @endif
                                @endauth

                                <!-- Action Button -->
                                <div class="flex space-x-3">
                                    <a href="{{ route('user.exams.show', $exam) }}" 
                                       class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg text-center transition duration-200">
                                        <i class="fas fa-eye mr-2"></i>View Details
                                    </a>
                                    
                                    @auth
                                        @if(!isset($userAttempts[$exam->id]) || !$exam->max_attempts || $userAttempts[$exam->id] < $exam->max_attempts)
                                            <a href="{{ route('user.exams.start', $exam) }}" 
                                               class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200"
                                               onclick="return confirm('Are you ready to start this exam? Make sure you have enough time to complete it.')">
                                                <i class="fas fa-play mr-2"></i>Start
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" 
                                           class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($exams->hasPages())
                    <div class="mt-8">
                        {{ $exams->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No exams found</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            @if(request()->hasAny(['search', 'category_id', 'level']))
                                Try adjusting your search criteria.
                            @else
                                No exams are currently available.
                            @endif
                        </p>
                        @if(request()->hasAny(['search', 'category_id', 'level']))
                            <div class="mt-6">
                                <a href="{{ route('user.exams.index') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    View All Exams
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>