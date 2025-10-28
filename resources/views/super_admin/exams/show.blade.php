<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $exam->title }}</h2>
                            <p class="text-gray-600 mt-1">{{ $exam->category->name ?? 'No Category' }} • {{ ucfirst($exam->level) }} Level</p>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('super-admin.exams.edit', $exam) }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                <i class="fas fa-edit mr-2"></i>Edit
                            </a>
                            <a href="{{ route('super-admin.exams.index') }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
                                <i class="fas fa-arrow-left mr-2"></i>Back
                            </a>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <div class="flex items-center">
                                <div class="p-2 bg-blue-500 rounded-lg">
                                    <i class="fas fa-question-circle text-white text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-blue-600">Total Questions</p>
                                    <p class="text-2xl font-bold text-blue-900">{{ $stats['total_questions'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-green-50 p-6 rounded-lg">
                            <div class="flex items-center">
                                <div class="p-2 bg-green-500 rounded-lg">
                                    <i class="fas fa-users text-white text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-green-600">Total Attempts</p>
                                    <p class="text-2xl font-bold text-green-900">{{ $stats['total_attempts'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-yellow-50 p-6 rounded-lg">
                            <div class="flex items-center">
                                <div class="p-2 bg-yellow-500 rounded-lg">
                                    <i class="fas fa-check-circle text-white text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-yellow-600">Completed</p>
                                    <p class="text-2xl font-bold text-yellow-900">{{ $stats['completed_attempts'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-purple-50 p-6 rounded-lg">
                            <div class="flex items-center">
                                <div class="p-2 bg-purple-500 rounded-lg">
                                    <i class="fas fa-chart-line text-white text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-purple-600">Avg Score</p>
                                    <p class="text-2xl font-bold text-purple-900">{{ number_format($stats['average_score'], 1) }}%</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Exam Details -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Main Details -->
                        <div class="lg:col-span-2">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Exam Details</h3>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500">Description</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $exam->description }}</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500">Duration</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $exam->duration_minutes }} minutes</p>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-500">Passing Score</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $exam->passing_score }}%</p>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-500">Max Attempts</label>
                                            <p class="mt-1 text-sm text-gray-900">
                                                {{ $exam->max_attempts ? $exam->max_attempts : 'Unlimited' }}
                                            </p>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-500">Status</label>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                {{ $exam->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $exam->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Settings -->
                        <div>
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Settings</h3>
                                
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Shuffle Questions</span>
                                        <span class="text-sm font-medium {{ $exam->shuffle_questions ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $exam->shuffle_questions ? 'Yes' : 'No' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Shuffle Choices</span>
                                        <span class="text-sm font-medium {{ $exam->shuffle_choices ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $exam->shuffle_choices ? 'Yes' : 'No' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Show Results</span>
                                        <span class="text-sm font-medium {{ $exam->show_results_immediately ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $exam->show_results_immediately ? 'Immediately' : 'Later' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Allow Retakes</span>
                                        <span class="text-sm font-medium {{ $exam->allow_retakes ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $exam->allow_retakes ? 'Yes' : 'No' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>