<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', fn() => redirect()->route('dashboard'))->name('home');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Quizzes (CRUD)
    Route::resource('quizzes', QuizController::class);
    Route::get('/quizzes/{quiz}/preview', [QuizController::class, 'preview'])->name('quizzes.preview');

    // Questions (nested under quiz)
    Route::prefix('quizzes/{quiz}/questions')->name('quizzes.questions.')->group(function () {
        Route::get('/', [QuestionController::class, 'index'])->name('index');
        Route::get('/create', [QuestionController::class, 'create'])->name('create');
        Route::post('/', [QuestionController::class, 'store'])->name('store');
        Route::get('/{question}/edit', [QuestionController::class, 'edit'])->name('edit');
        Route::put('/{question}', [QuestionController::class, 'update'])->name('update');
        Route::delete('/{question}', [QuestionController::class, 'destroy'])->name('destroy');
        Route::post('/reorder', [QuestionController::class, 'reorder'])->name('reorder');
    });

    // Game
    Route::get('/quizzes/{quiz}/lobby', [GameController::class, 'lobby'])->name('game.lobby');
    Route::post('/quizzes/{quiz}/start-session', [GameController::class, 'startSession'])->name('game.start');
    Route::get('/game/{session}/host', [GameController::class, 'host'])->name('game.host');
    Route::post('/game/{session}/begin', [GameController::class, 'beginGame'])->name('game.begin');
    Route::post('/game/{session}/advance', [GameController::class, 'advance'])->name('game.advance');
    Route::get('/game/{session}/play', [GameController::class, 'play'])->name('game.play');
    Route::post('/game/{session}/answer', [GameController::class, 'submitAnswer'])->name('game.answer');
    Route::get('/game/{session}/results', [GameController::class, 'results'])->name('game.results');
    Route::post('/game/join', [GameController::class, 'join'])->name('game.join');

    // Chat
    Route::get('/game/{session}/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/game/{session}/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::delete('/game/{session}/chat/{message}', [ChatController::class, 'destroy'])->name('chat.destroy');

    // Export
    Route::prefix('game/{session}/export')->name('export.')->group(function () {
        Route::get('/csv', [ExportController::class, 'csv'])->name('csv');
        Route::get('/excel', [ExportController::class, 'excel'])->name('excel');
        Route::post('/pdf', [ExportController::class, 'pdf'])->name('pdf');
    });

    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
        Route::get('/quizzes', [AdminController::class, 'quizzes'])->name('quizzes');
        Route::delete('/quizzes/{quiz}', [AdminController::class, 'destroyQuiz'])->name('quizzes.destroy');
        Route::get('/sessions', [AdminController::class, 'sessions'])->name('sessions');
        Route::get('/activity-log', [AdminController::class, 'activityLog'])->name('activity-log');
    });
});
