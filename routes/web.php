<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Student\AuthController as StudentAuthController;
use App\Http\Controllers\Admin\AdminDataController as AdminDataController;
use App\Http\Controllers\Admin\PositionController as PositionController;
use App\Http\Controllers\Admin\ElectionController as ElectionController;
use App\Http\Controllers\Admin\VoterController as VoterController;
use App\Http\Controllers\Admin\CandidateController as CandidateController;
use App\Http\Controllers\Student\StudentVoteController as StudentVoteController;
use App\Http\Controllers\Admin\ResultController as ResultController;
use App\Http\Controllers\Admin\ReportController as ReportController;


// Landing page
Route::get('/', function () {
    return view('landingpage');
});

// --------------------- Admin Routes ---------------------
Route::prefix('admin')->group(function () {
    // Admin Authentication Routes
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])
        ->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    // Dashboard Routes
    Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminDataController::class, 'adminDashboard'])
        ->name('admin.dashboard');
       
    // Elections Routes
     Route::get('elections', [ElectionController::class, 'index'])
        ->name('admin.elections');
    Route::post('elections/store', [ElectionController::class, 'store'])
        ->name('admin.elections.store');
    Route::put('elections/{election}', [ElectionController::class, 'update'])
        ->name('admin.elections.update');
    Route::delete('elections/{election}', [ElectionController::class, 'destroy'])
        ->name('admin.elections.destroy');
    
    // Position Routes
    Route::get('/positions', [PositionController::class, 'index'])
        ->name('admin.positions');
    Route::post('/positions/store', [PositionController::class, 'store'])
        ->name('admin.positions.store');
    Route::put('/positions/{position}', [PositionController::class, 'update'])
        ->name('admin.positions.update');
    Route::delete('/positions/{position}', [PositionController::class, 'destroy'])
        ->name('admin.positions.destroy');

    // Candidates Routes
    Route::get('/candidates', [CandidateController::class, 'index'])
        ->name('admin.candidates');
    Route::post('/candidates', [CandidateController::class, 'store'])
        ->name('admin.candidates.store');
    Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])
        ->name('admin.candidates.update');
    Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])
        ->name('admin.candidates.destroy');


    // Voters Routes
    Route::get('/voters', [VoterController::class, 'index'])
        ->name('admin.voters');
    Route::post('/voters/import', [VoterController::class, 'import'])
        ->name('admin.voters.import');
    Route::get('/admin/voters/download-credentials', [VoterController::class, 'downloadCredentials'])
        ->name('admin.voters.downloadCredentials');
    Route::get('/voters/download/{grade}/{section}', [VoterController::class, 'downloadSectionCredentials'])
        ->name('admin.voters.downloadSection');
    Route::delete('/voters/destroy-all', [VoterController::class, 'destroyAll'])
        ->name('admin.voters.destroyAll');
    Route::delete('/voters/{student}', [VoterController::class, 'destroy'])
        ->name('admin.voters.destroy');


    // Results Routes
    Route::get('/results', [ResultController::class, 'allElections'])
        ->name('admin.results');
    Route::get('admin/reports/{election_id}/download', [ReportController::class, 'download'])
        ->name('admin.reports.download');

   
    });
});

// --------------------- Student Routes ---------------------
Route::prefix('student')->group(function () {

    // Student Authentication Routes
    Route::get('login', [StudentAuthController::class, 'showLoginForm'])
        ->name('student.login');
    Route::post('login', [StudentAuthController::class, 'login'])
        ->name('student.login.submit');
    Route::post('logout', [StudentAuthController::class, 'logout'])
        ->name('student.logout');

    // Dashboard Routes
    Route::middleware('auth:student')->group(function () {
    Route::get('/dashboard', [ElectionController::class, 'studentDashboard'])
        ->name('student.dashboard');

    // Cast Votes Routes
    Route::get('cast_votes/{election}', [StudentVoteController::class, 'show'])
        ->name('student.cast_votes');
    Route::post('/student/election/{election}/submit', [StudentVoteController::class, 'submit'])
        ->name('student.vote.submit');



    // Profile Routes
    Route::view('profile', 'student.profile')
        ->name('student.profile');

   
    });
});
