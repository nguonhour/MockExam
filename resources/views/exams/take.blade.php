<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $exam->title }}
                </h2>
                <p class="text-gray-600 text-sm">{{ $exam->category->name }} • {{ ucfirst($exam->level) }} Level</p>
            </div>
            <div class="text-right">
                <div id="timer" class="text-2xl font-bold text-red-600">
                    <!-- Timer will be populated by JavaScript -->
                </div>
                <p class="text-sm text-gray-600">Time Remaining</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Progress Bar -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">
                            Question {{ $currentQuestionIndex + 1 }} of {{ $attemptDetails->count() }}
                        </span>
                        <span class="text-sm text-gray-500">
                            {{ round((($currentQuestionIndex + 1) / $attemptDetails->count()) * 100) }}% Complete
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                             style="width: {{ (($currentQuestionIndex + 1) / $attemptDetails->count()) * 100 }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Question Navigation -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4">
                    <div class="flex flex-wrap gap-2">
                        @foreach($attemptDetails as $index => $detail)
                            <a href="{{ route('exams.take', [$exam, $attempt, 'q' => $index + 1]) }}" 
                               class="w-10 h-10 flex items-center justify-center rounded-lg text-sm font-medium transition-colors
                                   {{ $index === $currentQuestionIndex ? 'bg-blue-600 text-white' : 
                                      ($detail->user_answer ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600 hover:bg-gray-200') }}">
                                {{ $index + 1 }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Question Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Question Title -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            {{ $currentQuestion->title }}
                        </h3>
                        <div class="flex items-center space-x-4 text-sm text-gray-600 mb-4">
                            <span class="flex items-center">
                                <i class="fas fa-star mr-1 text-yellow-500"></i>
                                {{ $currentQuestion->points }} points
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-layer-group mr-1 text-blue-500"></i>
                                {{ ucfirst($currentQuestion->difficulty_level) }}
                            </span>
                            @if($currentQuestion->time_limit)
                                <span class="flex items-center">
                                    <i class="fas fa-clock mr-1 text-orange-500"></i>
                                    {{ $currentQuestion->time_limit }}s limit
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Question Description -->
                    <div class="mb-6">
                        <div class="prose max-w-none">
                            {!! nl2br(e($currentQuestion->description)) !!}
                        </div>
                    </div>

                    <!-- Answer Options -->
                    <form id="question-form" class="mb-6">
                        @csrf
                        <input type="hidden" name="question_id" value="{{ $currentQuestion->id }}">
                        
                        @switch($currentQuestion->question_type)
                            @case('multiple_choice')
                                <div class="space-y-3">
                                    @foreach($choices as $index => $choice)
                                        <label class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                                            <input type="radio" 
                                                   name="answer" 
                                                   value="{{ $choice }}" 
                                                   {{ $currentDetail->user_answer === $choice ? 'checked' : '' }}
                                                   class="mt-1 mr-3 text-blue-600 border-gray-300 focus:ring-blue-500">
                                            <span class="flex-1">{{ $choice }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @break

                            @case('true_false')
                                <div class="space-y-3">
                                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                                        <input type="radio" 
                                               name="answer" 
                                               value="True" 
                                               {{ $currentDetail->user_answer === 'True' ? 'checked' : '' }}
                                               class="mr-3 text-blue-600 border-gray-300 focus:ring-blue-500">
                                        <span>True</span>
                                    </label>
                                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                                        <input type="radio" 
                                               name="answer" 
                                               value="False" 
                                               {{ $currentDetail->user_answer === 'False' ? 'checked' : '' }}
                                               class="mr-3 text-blue-600 border-gray-300 focus:ring-blue-500">
                                        <span>False</span>
                                    </label>
                                </div>
                                @break

                            @case('fill_blank')
                                <div>
                                    <input type="text" 
                                           name="answer" 
                                           value="{{ $currentDetail->user_answer }}"
                                           placeholder="Enter your answer..."
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                @break

                            @case('essay')
                                <div>
                                    <textarea name="answer" 
                                              rows="8" 
                                              placeholder="Enter your essay answer..."
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ $currentDetail->user_answer }}</textarea>
                                </div>
                                @break
                        @endswitch
                    </form>

                    <!-- Navigation Buttons -->
                    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                        <div>
                            @if($currentQuestionIndex > 0)
                                <a href="{{ route('exams.take', [$exam, $attempt, 'q' => $currentQuestionIndex]) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition duration-150">
                                    <i class="fas fa-arrow-left mr-2"></i>Previous
                                </a>
                            @endif
                        </div>

                        <div class="flex space-x-3">
                            <button type="button" 
                                    onclick="saveAnswer()" 
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150">
                                <i class="fas fa-save mr-2"></i>Save Answer
                            </button>

                            @if($currentQuestionIndex < $attemptDetails->count() - 1)
                                <a href="{{ route('exams.take', [$exam, $attempt, 'q' => $currentQuestionIndex + 2]) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition duration-150">
                                    Next<i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            @else
                                <button type="button" 
                                        onclick="submitExam()" 
                                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition duration-150">
                                    <i class="fas fa-check mr-2"></i>Submit Exam
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Confirmation Modal -->
    <div id="submit-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-2">Submit Exam?</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Are you sure you want to submit this exam? You won't be able to change your answers after submission.
                    </p>
                    <div id="unanswered-questions" class="hidden mt-4 p-3 bg-yellow-100 rounded-lg">
                        <p class="text-sm text-yellow-800 font-medium">Warning: You have unanswered questions!</p>
                        <p class="text-xs text-yellow-700 mt-1">Questions: <span id="unanswered-list"></span></p>
                    </div>
                </div>
                <div class="items-center px-4 py-3">
                    <div class="flex space-x-3">
                        <button id="confirm-submit" 
                                class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                            Yes, Submit
                        </button>
                        <button onclick="closeSubmitModal()" 
                                class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let timeRemaining = {{ $timeRemaining ?? 0 }};
        let timerInterval;
        let autoSaveInterval;

        // Initialize timer
        function initTimer() {
            if (timeRemaining > 0) {
                updateTimerDisplay();
                timerInterval = setInterval(function() {
                    timeRemaining--;
                    updateTimerDisplay();
                    
                    if (timeRemaining <= 0) {
                        clearInterval(timerInterval);
                        alert('Time is up! The exam will be submitted automatically.');
                        submitExam(true);
                    }
                }, 1000);
            }
        }

        function updateTimerDisplay() {
            const hours = Math.floor(timeRemaining / 3600);
            const minutes = Math.floor((timeRemaining % 3600) / 60);
            const seconds = timeRemaining % 60;
            
            let display = '';
            if (hours > 0) {
                display = `${hours.toString().padStart(2, '0')}:`;
            }
            display += `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            document.getElementById('timer').textContent = display;
            
            // Change color based on remaining time
            const timerElement = document.getElementById('timer');
            if (timeRemaining <= 300) { // 5 minutes
                timerElement.className = 'text-2xl font-bold text-red-600';
            } else if (timeRemaining <= 600) { // 10 minutes
                timerElement.className = 'text-2xl font-bold text-orange-600';
            } else {
                timerElement.className = 'text-2xl font-bold text-green-600';
            }
        }

        // Auto-save functionality
        function initAutoSave() {
            autoSaveInterval = setInterval(function() {
                saveAnswer(false); // Don't show success message for auto-save
            }, 30000); // Auto-save every 30 seconds
        }

        function saveAnswer(showMessage = true) {
            const form = document.getElementById('question-form');
            const formData = new FormData(form);
            
            fetch(`{{ route('exams.save-answer', [$exam, $attempt]) }}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && showMessage) {
                    showNotification('Answer saved successfully!', 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (showMessage) {
                    showNotification('Failed to save answer', 'error');
                }
            });
        }

        function submitExam(autoSubmit = false) {
            if (!autoSubmit) {
                // Check for unanswered questions
                checkUnansweredQuestions();
                document.getElementById('submit-modal').classList.remove('hidden');
                return;
            }
            
            // Save current answer before submitting
            saveAnswer(false);
            
            // Submit the exam
            window.location.href = `{{ route('exams.submit', [$exam, $attempt]) }}`;
        }

        function checkUnansweredQuestions() {
            const unansweredQuestions = [];
            @foreach($attemptDetails as $index => $detail)
                @if(!$detail->user_answer)
                    unansweredQuestions.push({{ $index + 1 }});
                @endif
            @endforeach
            
            if (unansweredQuestions.length > 0) {
                document.getElementById('unanswered-questions').classList.remove('hidden');
                document.getElementById('unanswered-list').textContent = unansweredQuestions.join(', ');
            }
        }

        function closeSubmitModal() {
            document.getElementById('submit-modal').classList.add('hidden');
        }

        function showNotification(message, type) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 
                'bg-red-100 border border-red-400 text-red-700'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            initTimer();
            initAutoSave();
            
            // Confirm submit button
            document.getElementById('confirm-submit').addEventListener('click', function() {
                submitExam(true);
            });
            
            // Auto-save on answer change
            const answerInputs = document.querySelectorAll('input[name="answer"], textarea[name="answer"]');
            answerInputs.forEach(input => {
                input.addEventListener('change', function() {
                    setTimeout(() => saveAnswer(false), 1000); // Debounce
                });
            });
            
            // Prevent accidental page refresh
            window.addEventListener('beforeunload', function(e) {
                e.preventDefault();
                e.returnValue = 'Are you sure you want to leave? Your progress may be lost.';
            });
        });

        // Cleanup intervals when leaving page
        window.addEventListener('beforeunload', function() {
            if (timerInterval) clearInterval(timerInterval);
            if (autoSaveInterval) clearInterval(autoSaveInterval);
        });
    </script>
    @endpush
</x-app-layout>