<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Exam Analytics') }} - {{ $exam->title }}
            </h2>
            <a href="{{ route('super-admin.exams.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Back to Exams
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-blue-600">{{ $stats['total_attempts'] ?? 0 }}</div>
                    <div class="text-gray-600">Total Attempts</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-green-600">{{ number_format($stats['avg_score'] ?? 0, 1) }}%
                    </div>
                    <div class="text-gray-600">Average Score</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-purple-600">
                        {{ number_format($stats['completion_rate'] ?? 0, 1) }}%
                    </div>
                    <div class="text-gray-600">Completion Rate</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <div class="text-2xl font-bold text-orange-600">
                        {{ number_format(($stats['avg_time'] ?? 0) / 60, 0) }}m
                    </div>
                    <div class="text-gray-600">Avg. Time</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Exam Performance Analytics</h3>
                    <p class="text-gray-600">Detailed analytics for this exam will be displayed here.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>