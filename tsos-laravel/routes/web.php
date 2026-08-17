<?php

use App\Http\Controllers\AbstractSubmissionController;
use App\Http\Controllers\DoctorProfileController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Abstract Submissions
Route::prefix('abstracts')->name('abstracts.')->group(function () {
    Route::get('/submit', [AbstractSubmissionController::class, 'create'])->name('create');
    Route::post('/submit', [AbstractSubmissionController::class, 'store'])->name('store');
    Route::get('/{abstract}', [AbstractSubmissionController::class, 'show'])->name('show');
});

// Backward-compatible CI3 aliases
Route::get('/opensubmitAbstract', [AbstractSubmissionController::class, 'create']);
Route::post('/submitAbstract', [AbstractSubmissionController::class, 'store']);

// Doctor Profile Module
Route::middleware('auth')->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/profile/{memberId}', [DoctorProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/{memberId}/edit', [DoctorProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/{memberId}', [DoctorProfileController::class, 'update'])->name('profile.update');
});

// Backward-compatible Doctor Profile aliases
Route::get('/Profile/{memberId}', [DoctorProfileController::class, 'show']);
Route::get('/AddProfile/{memberId}', [DoctorProfileController::class, 'edit']);

// Print & PDF exports
Route::middleware('auth')->prefix('prints')->name('prints.')->group(function () {
    Route::get('/abstract/{id}/pdf', [PrintController::class, 'downloadAbstractPdf'])->name('abstract.pdf');
    Route::get('/member/{id}/badge', [PrintController::class, 'downloadMemberBadge'])->name('member.badge');
});

require __DIR__.'/auth.php';
