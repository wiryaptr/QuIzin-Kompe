<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\GameplayController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\QuizAIGenerateController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/room/join', function () {
    return view('rooms.join');
})->name('rooms.join.form');

Route::get('/rooms/{code}/nickname', [ParticipantController::class, 'nicknameForm'])
    ->name('rooms.nickname');

Route::post('/rooms/{code}/nickname', [ParticipantController::class, 'storeNickname'])
    ->name('rooms.nickname.store');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('quizzes/{quiz}/stats', [QuizController::class, 'stats'])->name('quizzes.stats');

    Route::post('/quizzes/{quiz}/questions/generate', QuizAIGenerateController::class)
        ->middleware('throttle:5,1')
        ->name('quizzes.questions.generate');
    Route::resource('quizzes', QuizController::class);
    Route::resource('quizzes.questions', QuestionController::class)
        ->shallow()
        ->except(['show']);
});

Route::prefix('rooms')->name('rooms.')->group(function () {
    // Manajemen room & lobby
    Route::post('/', [RoomController::class, 'store'])->name('store');
    Route::get('/{code}/lobby', [RoomController::class, 'lobby'])->name('lobby');
    Route::post('/{code}/start', [RoomController::class, 'start'])->name('start');
    Route::post('/{code}/finish', [RoomController::class, 'finish'])->name('finish');

    // Peserta
    Route::post('/join', [ParticipantController::class, 'join'])->name('join');
    Route::get('/{code}/participants', [ParticipantController::class, 'indexByRoom'])->name('participants');

    // Gameplay & leaderboard
    Route::get('/{code}/questions', [GameplayController::class, 'questions'])->name('questions');
    Route::post('/{code}/answers', [GameplayController::class, 'submitAnswer'])->name('answers.submit');
    Route::get('/{code}/leaderboard', [LeaderboardController::class, 'roomLeaderboard'])->name('leaderboard');
});

Route::get('/history/{userId?}', [LeaderboardController::class, 'userHistory'])->name('history.index');

Route::get('/rooms/join-code', function () {
    return view('rooms.join-code'); // sesuaikan dengan nama file blade kamu
})->name('rooms.join-code');

Route::post('/rooms/{code}/leave', [RoomController::class, 'leave'])->name('rooms.leave');

Route::middleware('auth')->group(function () {
    Route::get('/reports', [LeaderboardController::class, 'historyPage'])->name('reports.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search/quizzes', [DashboardController::class, 'searchQuizzes'])->name('quizzes.search');
});