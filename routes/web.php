<?php

use App\Livewire\About;
use App\Livewire\Contact;
use App\Livewire\Services;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\ProfileController;
use App\Models\AuthenticationProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\PhoneAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\SuperAdminQuestionsController;
use App\Http\Controllers\SuperAdminExamsController;
use App\Http\Controllers\CategoriesController;

// Add missing controller imports
use App\Http\Controllers\AdminQuestionsController;
use App\Http\Controllers\AdminExamsController;
use App\Http\Controllers\ExamsController;
use App\Http\Controllers\ExamAttemptsController;
use App\Http\Controllers\UniversitiesController;
use App\Http\Controllers\SubjectsController;
use App\Http\Controllers\StudentResultsController;
use App\Http\Controllers\AdminAnswerKeysController;
use App\Http\Controllers\AdminAnswerKeysHistoriesController;
use App\Http\Controllers\QuestionOptionsController;
use App\Http\Controllers\LeaderboardsController;
use App\Http\Controllers\ExamSettingsController;
use App\Http\Controllers\StudentRankingController;
use App\Http\Controllers\ExamAttemptDetailsController;

// ===== PUBLIC ROUTES =====
Route::view('/', 'welcome');
Route::get('about', About::class);
Route::get('contact', Contact::class);
Route::get('services', Services::class);

// ===== AUTHENTICATION ROUTES =====
Route::get('auth/{provider}', [SocialLoginController::class, 'redirect']);
Route::get('auth/{provider}/callback', [SocialLoginController::class, 'callback']);

Route::get('/auth/phone/register', [PhoneAuthController::class, 'showRegister'])->name('phone.register');
Route::post('/auth/phone/send-otp', [PhoneAuthController::class, 'sendOTP'])->name('phone.send-otp');
Route::post('/auth/phone/verify-otp', [PhoneAuthController::class, 'verifyOTP'])->name('phone.verify-otp');
Route::get('/auth/phone/login', [PhoneAuthController::class, 'showLogin'])->name('phone.login');

// ===== DASHBOARD ROUTING =====
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if (!$user) {
        return redirect('/login');
    }
    
    switch ($user->getUserRole()) {
        case 'super_admin':
            return redirect()->route('super-admin.dashboard');
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'user':
            return redirect()->route('user.dashboard');
        default:
            return view('dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// ===== AUTHENTICATED ROUTES =====
Route::middleware('auth')->group(function () {
    
    // ===== SUPER ADMIN ROUTES =====
    Route::middleware(['super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
        
        // Dashboard & System
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/system', [SuperAdminController::class, 'systemSettings'])->name('system');
        Route::get('/analytics', [SuperAdminController::class, 'analytics'])->name('analytics');
        Route::get('/admin', [SuperAdminController::class, 'admin'])->name('admin');

        // Route::get('/analytics', [SuperAdminController::class, 'analytics'])->name('analytics');
        // Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
        // Route::get('/questions', [SuperAdminQuestionsController::class, 'index'])->name('questions');
        // Route::get('/categories', [CategoriesController::class, 'index'])->name('categories');
        // Route::get('/exams', [SuperAdminExamsController::class, 'index'])->name('exams');

        // User Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [SuperAdminController::class, 'users'])->name('index');
            Route::get('/create', [SuperAdminController::class, 'createUser'])->name('create');
            Route::post('/', [SuperAdminController::class, 'storeUser'])->name('store');
            Route::get('/{user}/edit', [SuperAdminController::class, 'editUser'])->name('edit');
            Route::put('/{user}', [SuperAdminController::class, 'updateUser'])->name('update');
            Route::delete('/{user}', [SuperAdminController::class, 'deleteUser'])->name('delete');
            Route::post('/bulk-action', [SuperAdminController::class, 'bulkUserAction'])->name('bulk-action');
            Route::patch('/{user}/toggle-status', [SuperAdminController::class, 'toggleUserStatus'])->name('toggle-status');
        });

        // Analytics & Reports
        Route::prefix('analytics')->name('analytics.')->group(function () {
            Route::get('/', [SuperAdminController::class, 'analytics'])->name('index');
            Route::get('/performance', [SuperAdminController::class, 'performanceAnalytics'])->name('performance');
            Route::get('/trends', [SuperAdminController::class, 'trendsAnalytics'])->name('trends');
            Route::get('/reports', [SuperAdminController::class, 'reportsAnalytics'])->name('reports');
            Route::post('/generate-report', [SuperAdminController::class, 'generateReport'])->name('generate-report');
        });

        // Question Management
        Route::prefix('questions')->name('questions.')->group(function () {
            Route::get('/', [SuperAdminQuestionsController::class, 'index'])->name('index');
            Route::get('/create', [SuperAdminQuestionsController::class, 'create'])->name('create');
            Route::post('/', [SuperAdminQuestionsController::class, 'store'])->name('store');
            Route::get('/{question}', [SuperAdminQuestionsController::class, 'show'])->name('show');
            Route::get('/{question}/edit', [SuperAdminQuestionsController::class, 'edit'])->name('edit');
            Route::put('/{question}', [SuperAdminQuestionsController::class, 'update'])->name('update');
            Route::delete('/{question}', [SuperAdminQuestionsController::class, 'destroy'])->name('destroy');
            Route::patch('/{question}/toggle-status', [SuperAdminQuestionsController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/bulk-action', [SuperAdminQuestionsController::class, 'bulkAction'])->name('bulk-action');
            Route::get('/template/download', [SuperAdminQuestionsController::class, 'downloadTemplate'])->name('template');
            Route::post('/import', [SuperAdminQuestionsController::class, 'import'])->name('import');
            Route::get('/export/{exam?}', [SuperAdminQuestionsController::class, 'export'])->name('export');
        });

        // Exam Management
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::get('/', [SuperAdminExamsController::class, 'index'])->name('index');
            Route::get('/create', [SuperAdminExamsController::class, 'create'])->name('create');
            Route::post('/', [SuperAdminExamsController::class, 'store'])->name('store');
            Route::get('/{exam}', [SuperAdminExamsController::class, 'show'])->name('show');
            Route::get('/{exam}/edit', [SuperAdminExamsController::class, 'edit'])->name('edit');
            Route::put('/{exam}', [SuperAdminExamsController::class, 'update'])->name('update');
            Route::delete('/{exam}', [SuperAdminExamsController::class, 'destroy'])->name('destroy');
            Route::patch('/{exam}/toggle-status', [SuperAdminExamsController::class, 'toggleStatus'])->name('toggle-status');
            
            // Exam specific actions
            Route::get('/{exam}/questions', [SuperAdminExamsController::class, 'questions'])->name('questions');
            Route::post('/{exam}/questions', [SuperAdminExamsController::class, 'addQuestions'])->name('exams.add-questions');
            Route::delete('/{exam}/questions/{question}', [SuperAdminExamsController::class, 'removeQuestion'])->name('exams.remove-question');
            Route::post('/{exam}/randomize', [SuperAdminExamsController::class, 'randomizeQuestions'])->name('exams.randomize');
            Route::get('/{exam}/settings', [SuperAdminExamsController::class, 'settings'])->name('settings');
            Route::put('/{exam}/settings', [SuperAdminExamsController::class, 'updateSettings'])->name('settings.update');
            Route::get('/{exam}/preview', [SuperAdminExamsController::class, 'preview'])->name('preview');
            Route::post('/{exam}/duplicate', [SuperAdminExamsController::class, 'duplicate'])->name('duplicate');
            
            // Analytics
            Route::get('/{exam}/analytics', [SuperAdminExamsController::class, 'analytics'])->name('analytics');
            Route::get('/{exam}/results', [SuperAdminExamsController::class, 'results'])->name('results');
            Route::get('/{exam}/attempts', [SuperAdminExamsController::class, 'attempts'])->name('attempts');
            
            // Export
            Route::get('/{exam}/export-results', [SuperAdminExamsController::class, 'exportResults'])->name('export-results');
            Route::get('/{exam}/export-questions', [SuperAdminExamsController::class, 'exportQuestions'])->name('export-questions');
        });

        // Category Management
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoriesController::class, 'index'])->name('index');
            Route::get('/create', [CategoriesController::class, 'create'])->name('create');
            Route::post('/', [CategoriesController::class, 'store'])->name('store');
            Route::get('/{category}', [CategoriesController::class, 'show'])->name('show');
            Route::get('/{category}/edit', [CategoriesController::class, 'edit'])->name('edit');
            Route::put('/{category}', [CategoriesController::class, 'update'])->name('update');
            Route::delete('/{category}', [CategoriesController::class, 'destroy'])->name('destroy');
            Route::patch('/{category}/toggle-status', [CategoriesController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Universities Management
        Route::prefix('universities')->name('universities.')->group(function () {
            Route::get('/', [UniversitiesController::class, 'index'])->name('index');
            Route::get('/create', [UniversitiesController::class, 'create'])->name('create');
            Route::post('/', [UniversitiesController::class, 'store'])->name('store');
            Route::get('/{university}', [UniversitiesController::class, 'show'])->name('show');
            Route::get('/{university}/edit', [UniversitiesController::class, 'edit'])->name('edit');
            Route::put('/{university}', [UniversitiesController::class, 'update'])->name('update');
            Route::delete('/{university}', [UniversitiesController::class, 'destroy'])->name('destroy');
            Route::patch('/{university}/toggle-status', [UniversitiesController::class, 'toggleStatus'])->name('toggle-status');
            // Route::get('/statistics/data', [UniversitiesController::class, 'statistics'])->name('statistics');
        });

        // Subjects Management
        Route::prefix('subjects')->name('subjects.')->group(function () {
            Route::get('/', [SubjectsController::class, 'index'])->name('index');
            Route::get('/create', [SubjectsController::class, 'create'])->name('create');
            Route::post('/', [SubjectsController::class, 'store'])->name('store');
            Route::get('/{subject}', [SubjectsController::class, 'show'])->name('show');
            Route::get('/{subject}/edit', [SubjectsController::class, 'edit'])->name('edit');
            Route::put('/{subject}', [SubjectsController::class, 'update'])->name('update');
            Route::delete('/{subject}', [SubjectsController::class, 'destroy'])->name('destroy');
            Route::patch('/{subject}/toggle-status', [SubjectsController::class, 'toggleStatus'])->name('toggle-status');
            // Route::get('/category/{category}', [SubjectsController::class, 'getByCategory'])->name('by-category');
            // Route::get('/statistics/data', [SubjectsController::class, 'statistics'])->name('statistics');
        });

        // System Monitoring
        Route::prefix('monitoring')->name('monitoring.')->group(function () {
            Route::get('/live', [SuperAdminController::class, 'liveMonitoring'])->name('live');
            Route::get('/api/live-data', [SuperAdminController::class, 'apiLiveData'])->name('api.live-data');
            Route::get('/audit-logs', [SuperAdminController::class, 'auditLogs'])->name('audit-logs');
            Route::get('/system-health', [SuperAdminController::class, 'systemHealth'])->name('system-health');
        });

        Route::resource('exams', SuperAdminExamsController::class);
        Route::resource('questions', SuperAdminQuestionsController::class);
    });
    
    // ===== ADMIN ROUTES =====
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard & Basic Admin
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/content', [AdminController::class, 'content'])->name('content');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');

        // Question Management (Limited)
        Route::prefix('questions')->name('questions.')->group(function () {
            Route::get('/', [AdminQuestionsController::class, 'index'])->name('index');
            Route::get('/create', [AdminQuestionsController::class, 'create'])->name('create');
            Route::post('/', [AdminQuestionsController::class, 'store'])->name('store');
            Route::get('/{question}/edit', [AdminQuestionsController::class, 'edit'])->name('edit');
            Route::put('/{question}', [AdminQuestionsController::class, 'update'])->name('update');
            Route::delete('/{question}', [AdminQuestionsController::class, 'destroy'])->name('destroy');
            Route::patch('/{question}/toggle-status', [AdminQuestionsController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Exam Management (Limited)
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::get('/', [AdminExamsController::class, 'index'])->name('index');
            Route::get('/create', [AdminExamsController::class, 'create'])->name('create');
            Route::post('/', [AdminExamsController::class, 'store'])->name('store');
            Route::get('/{exam}', [AdminExamsController::class, 'show'])->name('show');
            Route::get('/{exam}/edit', [AdminExamsController::class, 'edit'])->name('edit');
            Route::put('/{exam}', [AdminExamsController::class, 'update'])->name('update');
            Route::delete('/{exam}', [AdminExamsController::class, 'destroy'])->name('destroy');
            Route::patch('/{exam}/toggle-status', [AdminExamsController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Answer Keys Management
        Route::prefix('answer-keys')->name('answer-keys.')->group(function () {
            Route::get('/', [AdminAnswerKeysController::class, 'index'])->name('index');
            Route::get('/create', [AdminAnswerKeysController::class, 'create'])->name('create');
            Route::post('/', [AdminAnswerKeysController::class, 'store'])->name('store');
            Route::get('/{answerKey}', [AdminAnswerKeysController::class, 'show'])->name('show');
            Route::get('/{answerKey}/edit', [AdminAnswerKeysController::class, 'edit'])->name('edit');
            Route::put('/{answerKey}', [AdminAnswerKeysController::class, 'update'])->name('update');
            Route::delete('/{answerKey}', [AdminAnswerKeysController::class, 'destroy'])->name('destroy');
        });

        // Answer Keys History
        Route::prefix('answer-keys-histories')->name('answer-keys-histories.')->group(function () {
            Route::get('/', [AdminAnswerKeysHistoriesController::class, 'index'])->name('index');
            Route::get('/{history}', [AdminAnswerKeysHistoriesController::class, 'show'])->name('show');
            Route::get('/{history}/compare', [AdminAnswerKeysHistoriesController::class, 'compareAnswerKeys'])->name('compare');
            Route::get('/export/csv', [AdminAnswerKeysHistoriesController::class, 'export'])->name('export');
            Route::post('/bulk-mark-processed', [AdminAnswerKeysHistoriesController::class, 'bulkMarkProcessed'])->name('bulk-mark-processed');
            Route::get('/api/statistics', [AdminAnswerKeysHistoriesController::class, 'getStatistics'])->name('statistics');
        });

        // Student Results Management
        Route::prefix('student-results')->name('student-results.')->group(function () {
            Route::get('/', [StudentResultsController::class, 'index'])->name('index');
            Route::get('/{result}', [StudentResultsController::class, 'show'])->name('show');
            Route::get('/export/csv', [StudentResultsController::class, 'export'])->name('export');
            Route::get('/statistics/data', [StudentResultsController::class, 'statistics'])->name('statistics');
            Route::post('/{result}/recalculate', [StudentResultsController::class, 'recalculateResult'])->name('recalculate');
        });

        // Exam Settings
        Route::prefix('exam-settings')->name('exam-settings.')->group(function () {
            Route::get('/', [ExamSettingsController::class, 'index'])->name('index');
            Route::get('/create', [ExamSettingsController::class, 'create'])->name('create');
            Route::post('/', [ExamSettingsController::class, 'store'])->name('store');
            Route::get('/{setting}/edit', [ExamSettingsController::class, 'edit'])->name('edit');
            Route::put('/{setting}', [ExamSettingsController::class, 'update'])->name('update');
            Route::delete('/{setting}', [ExamSettingsController::class, 'destroy'])->name('destroy');
        });

        // Leaderboards
        Route::prefix('leaderboards')->name('leaderboards.')->group(function () {
            Route::get('/', [LeaderboardsController::class, 'index'])->name('index');
            Route::get('/{exam}', [LeaderboardsController::class, 'show'])->name('show');
            Route::post('/generate', [LeaderboardsController::class, 'generate'])->name('generate');
            Route::delete('/{leaderboard}', [LeaderboardsController::class, 'destroy'])->name('destroy');
        });
    });
    
    // ===== USER/STUDENT ROUTES =====
    Route::middleware(['user'])->prefix('user')->name('user.')->group(function () {
        
        // Dashboard & Profile
        Route::get('/dashboard', [UsersController::class, 'dashboard'])->name('dashboard');
        Route::get('/preferences', [UsersController::class, 'preferences'])->name('preferences');
        Route::put('/preferences', [UsersController::class, 'updatePreferences'])->name('preferences.update');
        Route::get('/settings', [UsersController::class, 'settings'])->name('settings');
        Route::put('/settings', [UsersController::class, 'updateSettings'])->name('settings.update');

        // Available Exams
        Route::get('/exams', [UsersController::class, 'index'])->name('exams.index');
        Route::get('/exams/{exam}', [UsersController::class, 'show'])->name('exams.show');

        // My Results
        Route::get('/results', [StudentResultsController::class, 'myResults'])->name('results.index');
        Route::get('/results/{result}', [StudentResultsController::class, 'show'])->name('results.show');
        
        // Student Rankings
        Route::get('/rankings', [StudentRankingController::class, 'index'])->name('rankings.index');
        Route::get('/rankings/{exam}', [StudentRankingController::class, 'show'])->name('rankings.show');
    });

    // ===== EXAM TAKING SYSTEM (All authenticated users) =====
    Route::prefix('exam')->name('exam.')->group(function () {
        
        // Exam browsing
        Route::get('/categories', [ExamsController::class, 'categories'])->name('categories');
        Route::get('/category/{category}', [ExamsController::class, 'byCategory'])->name('by-category');
        Route::get('/search', [ExamsController::class, 'search'])->name('search');
        Route::get('/available', [ExamsController::class, 'available'])->name('available');
        Route::get('/completed', [ExamsController::class, 'completed'])->name('completed');
        
        // Exam taking
        Route::get('/{exam}', [ExamsController::class, 'show'])->name('show');
        Route::post('/{exam}/start', [ExamsController::class, 'start'])->name('start');
        Route::get('/{exam}/take/{attempt}', [ExamAttemptsController::class, 'take'])->name('take');
        Route::post('/{exam}/take/{attempt}/answer', [ExamAttemptsController::class, 'submitAnswer'])->name('submit-answer');
        Route::post('/{exam}/submit/{attempt}', [ExamsController::class, 'submit'])->name('submit');
        Route::get('/{exam}/results/{attempt}', [ExamsController::class, 'results'])->name('results');
        
        // Leaderboards & Rankings
        Route::get('/{exam}/leaderboard', [ExamsController::class, 'leaderboard'])->name('leaderboard');
    });

    // ===== EXAM ATTEMPTS MANAGEMENT =====
    Route::prefix('exam-attempts')->name('exam-attempts.')->group(function () {
        Route::get('/', [ExamAttemptsController::class, 'index'])->name('index');
        Route::get('/{attempt}', [ExamAttemptsController::class, 'show'])->name('show');
        
        // Admin only routes
        Route::middleware(['admin'])->group(function () {
            Route::delete('/{attempt}', [ExamAttemptsController::class, 'destroy'])->name('destroy');
            Route::post('/{attempt}/reset', [ExamAttemptsController::class, 'reset'])->name('reset');
            Route::post('/{attempt}/force-submit', [ExamAttemptsController::class, 'forceSubmit'])->name('force-submit');
            Route::post('/bulk-action', [ExamAttemptsController::class, 'bulkAction'])->name('bulk-action');
            Route::get('/analytics/overview', [ExamAttemptsController::class, 'analytics'])->name('analytics');
            Route::get('/export/csv', [ExamAttemptsController::class, 'export'])->name('export');
        });
    });

    // ===== API ROUTES FOR AJAX REQUESTS =====
    Route::prefix('api')->name('api.')->group(function () {
        // Exam related
        Route::get('/exam/{exam}/questions', [ExamsController::class, 'getQuestions'])->name('exam.questions');
        Route::post('/exam/{exam}/auto-save', [ExamAttemptsController::class, 'autoSave'])->name('exam.auto-save');
        Route::get('/exam/{exam}/time-remaining', [ExamAttemptsController::class, 'timeRemaining'])->name('exam.time-remaining');
        
        // User related
        Route::get('/user/notifications', [UsersController::class, 'getNotifications'])->name('user.notifications');
        Route::post('/user/mark-notification-read', [UsersController::class, 'markNotificationRead'])->name('user.mark-notification-read');
        
        // Data fetching
        Route::get('/subjects/university/{university}', [SubjectsController::class, 'getByUniversity'])->name('subjects.by-university');
        Route::get('/subjects/category/{category}', [SubjectsController::class, 'getByCategory'])->name('subjects.by-category');
        Route::get('/questions/exam/{exam}', [QuestionOptionsController::class, 'getByExam'])->name('questions.by-exam');
    });

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('super-admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/api/universities/{country}', [SuperAdminController::class, 'getUniversitiesByCountry']);
    Route::get('/api/subjects/{university}', [SuperAdminController::class, 'getSubjectsByUniversity']);
    Route::get('/api/exams/{subject}', [SuperAdminController::class, 'getExamsBySubject']);
});
// ===== WEBHOOK ROUTES (Outside auth middleware) =====
Route::prefix('webhooks')->name('webhooks.')->group(function () {
    Route::post('/exam-completed', [ExamAttemptsController::class, 'examCompletedWebhook'])->name('exam-completed');
    Route::post('/system-alert', [SuperAdminController::class, 'systemAlertWebhook'])->name('system-alert');
});

require __DIR__.'/auth.php';