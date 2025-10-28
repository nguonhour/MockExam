<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Performance Analytics') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">System Performance Metrics</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600">{{ number_format($metrics['avg_score'], 1) }}%</div>
                            <div class="text-sm text-gray-600">Average Score</div>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-green-600">{{ number_format($metrics['pass_rate'], 1) }}%</div>
                            <div class="text-sm text-gray-600">Pass Rate</div>
                        </div>
                        
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-purple-600">{{ number_format($metrics['completion_rate'], 1) }}%</div>
                            <div class="text-sm text-gray-600">Completion Rate</div>
                        </div>
                        
                        <div class="bg-orange-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-orange-600">{{ number_format($metrics['avg_exam_completion_time'] / 60, 0) }}m</div>
                            <div class="text-sm text-gray-600">Avg. Completion Time</div>
                        </div>
                    </div>

                    @if($topCategories->count() > 0)
                        <h4 class="text-md font-medium mb-4">Top Performing Categories</h4>
                        <div class="space-y-2">
                            @foreach($topCategories as $category)
                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                    <span class="font-medium">{{ $category->name }}</span>
                                    <span class="text-green-600 font-bold">{{ number_format($category->avg_score, 1) }}%</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No performance data available yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>