<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// OTP Verification Route
Route::get('/elections/{election}/verify', [App\Http\Controllers\OtpController::class, 'showVerifyForm'])
    ->middleware(['auth', 'verified'])
    ->name('elections.otp.show');

Route::post('/elections/{election}/verify', [App\Http\Controllers\OtpController::class, 'verifyOtp'])
    ->middleware(['auth', 'verified'])
    ->name('elections.otp.verify');

Route::post('/elections/{election}/resend-otp', [App\Http\Controllers\OtpController::class, 'resendOtp'])
    ->middleware(['auth', 'verified'])
    ->name('elections.otp.resend');



Route::get('/elections/{election}/ballot', [ElectionController::class, 'showBallot'])
    ->middleware(['auth', 'verified'])
    ->name('elections.ballot');

    Route::post('/elections/{election}/ballot', [ElectionController::class, 'submitBallot'])
    ->middleware(['auth', 'verified'])
    ->name('elections.vote');

    Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(['auth', IsAdmin::class])
    ->name('admin.dashboard');


    Route::get('/admin/elections/create', [AdminController::class, 'createElection'])
        ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
        ->name('admin.elections.create');


    Route::post('/admin/elections', [AdminController::class, 'storeElection'])
        ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
        ->name('admin.elections.store');


    Route::get('/admin/elections/{election}/edit', [AdminController::class, 'editElection'])
        ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
        ->name('admin.elections.edit');

    Route::put('/admin/elections/{election}', [AdminController::class, 'updateElection'])
        ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
        ->name('admin.elections.update');


    Route::delete('/admin/elections/{election}', [AdminController::class, 'deleteElection'])
        ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
        ->name('admin.elections.destroy');


Route::get('/admin/elections/{election}/manage', [AdminController::class, 'manageElection'])
    ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
    ->name('admin.elections.manage');


Route::post('/admin/elections/{election}/positions', [AdminController::class, 'storePosition'])
    ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
    ->name('admin.positions.store');


Route::post('/admin/positions/{position}/candidates', [AdminController::class, 'storeCandidate'])
    ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
    ->name('admin.candidates.store');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::get('/admin/audit-logs', [AdminController::class, 'viewAuditLogs'])
        ->middleware(['auth', App\Http\Middleware\IsAdmin::class])
        ->name('admin.audit_logs');

    require __DIR__.'/auth.php';

    Route::delete('/admin/candidates/{candidate}', [\App\Http\Controllers\CandidateController::class, 'destroy'])->name('admin.candidates.destroy');
