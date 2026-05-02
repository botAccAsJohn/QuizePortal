<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\AttemptController as StudentAttemptController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\HistoryController as StudentHistoryController;
use App\Http\Controllers\Student\LeaderboardController as StudentLeaderboardController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Teacher\AssignController as TeacherAssignController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\QuestionController as TeacherQuestionController;
use App\Http\Controllers\Teacher\QuizController as TeacherQuizController;
use App\Http\Controllers\Teacher\ResultController as TeacherResultController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [HomeController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::resource('quizzes', AdminQuizController::class)->only(['index', 'destroy']);
    Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'destroy']);
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});

Route::middleware(['auth', 'role:teacher|admin'])->prefix('teacher')->name('teacher.')->group(function (): void {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::resource('quizzes', TeacherQuizController::class);
    Route::patch('/quizzes/{quiz}/publish', [TeacherQuizController::class, 'publish'])->name('quizzes.publish');
    Route::post('/quizzes/{quiz}/questions', [TeacherQuestionController::class, 'store'])->name('questions.store');
    Route::post('/quizzes/{quiz}/questions/import', [TeacherQuestionController::class, 'importCsv'])->name('questions.import');
    Route::patch('/questions/{question}', [TeacherQuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [TeacherQuestionController::class, 'destroy'])->name('questions.destroy');
    Route::get('/quizzes/{quiz}/results', [TeacherResultController::class, 'index'])->name('results.index');
    Route::get('/quizzes/{quiz}/assign', [TeacherAssignController::class, 'show'])->name('assign.show');
    Route::post('/quizzes/{quiz}/assign', [TeacherAssignController::class, 'store'])->name('assign.store');
});

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function (): void {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/quizzes', [StudentQuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/start', [StudentAttemptController::class, 'start'])->name('quizzes.start');
    Route::get('/attempts/{attempt}', [StudentAttemptController::class, 'show'])->name('attempts.show');
    Route::post('/attempts/{attempt}/submit', [StudentAttemptController::class, 'submit'])->name('attempts.submit');
    Route::get('/attempts/{attempt}/result', [StudentAttemptController::class, 'result'])->name('attempts.result');
    Route::get('/history', [StudentHistoryController::class, 'index'])->name('history.index');
    Route::get('/leaderboard/{quiz}', [StudentLeaderboardController::class, 'show'])->name('leaderboard.show');
});

require __DIR__.'/auth.php';
