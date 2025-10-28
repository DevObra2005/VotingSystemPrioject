<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Student\AuthController as StudentAuthController;
use App\Http\Controllers\Admin\AdminDataController as AdminDataController;
use App\Http\Controllers\Student\StudentDataController as StudentDataController;
use App\Http\Controllers\Admin\PositionController as PositionController;
use App\Http\Controllers\Admin\ElectionController as ElectionController;


// Landing page
Route::get('/', function () {
    return view('landingpage');
});

// --------------------- Admin Routes ---------------------
Route::prefix('admin')->group(function () {
    // Admin Authentication Routes
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Dashboard Routes
    Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminDataController::class, 'adminDashboard'])->name('admin.dashboard');
       
    // Elections Routes
     Route::get('elections', [ElectionController::class, 'index'])
        ->name('admin.elections');
    Route::post('elections/store', [ElectionController::class, 'store'])
        ->name('admin.elections.store');
    Route::put('elections/{id}', [ElectionController::class, 'update'])
        ->name('admin.elections.update');
    Route::delete('elections/{id}', [ElectionController::class, 'destroy'])
        ->name('admin.elections.destroy');

    // Candidates Routes
    Route::view('candidates', 'admin.candidates')
        ->name('admin.candidates');
    
    // Position Routes
    Route::get('/positions', [PositionController::class, 'index'])
    ->name('admin.positions');
    Route::post('/positions/store', [PositionController::class, 'store'])
    ->name('admin.positions.store');
    Route::put('/positions/{id}', [PositionController::class, 'update'])
    ->name('admin.positions.update');
    Route::delete('/positions/{id}', [PositionController::class, 'destroy'])
    ->name('admin.positions.destroy');

    // Voters Routes
    Route::get('voters', [AdminDataController::class, 'voters'])
        ->name('admin.voters');


    // Results Routes
    Route::view('results', 'admin.results')
        ->name('admin.results');

    // Logs Routes
    Route::view('logs', 'admin.logs')
        ->name('admin.logs');
    });
});

// --------------------- Student Routes ---------------------
Route::prefix('student')->group(function () {

    // Student Authentication Routes
    Route::get('login', [StudentAuthController::class, 'showLoginForm'])->name('student.login');
    Route::post('login', [StudentAuthController::class, 'login'])->name('student.login.submit');
    Route::post('logout', [StudentAuthController::class, 'logout'])->name('student.logout');

    // Dashboard Routes
    Route::middleware('auth:student')->group(function () {
    Route::get('/dashboard', [StudentDataController::class, 'studentDashboard'])->name('student.dashboard');

    // Cast Votes Routes
    Route::view('cast_votes', 'student.cast_votes')
        ->name('student.cast_votes');


    // Profile Routes
    Route::view('profile', 'student.profile')
        ->name('student.profile');

    //Voting History Routes
    Route::view('voting_history', 'student.voting_history')
        ->name('student.voting_history');
    });
});
