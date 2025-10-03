<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;

// Redirect root naar /planner
Route::redirect('/', '/planner');

// Planner (US2) – homepage van de app
Route::get('/planner', [PlannerController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('planner.index');

Route::post('/planner/add', [PlannerController::class, 'add'])
    ->middleware('auth')
    ->name('planner.add');

Route::delete('/planner/remove', [PlannerController::class, 'remove'])
    ->middleware('auth')
    ->name('planner.remove');

// Profiel (US4)
Route::get('/profile-voeding', [ProfileController::class, 'show'])
    ->middleware('auth')
    ->name('profile.show');

Route::post('/profile-voeding', [ProfileController::class, 'save'])
    ->middleware('auth')
    ->name('profile.save');

// Tags (US6)
Route::get('/tags', [TagController::class, 'index'])
    ->middleware(['auth', 'can:admin'])
    ->name('tags.index');

Route::post('/tags', [TagController::class, 'store'])
    ->middleware(['auth', 'can:admin'])
    ->name('tags.store');

Route::delete('/tags/{tag}', [TagController::class, 'destroy'])
    ->middleware(['auth', 'can:admin'])
    ->name('tags.destroy');

// Breeze-profiel
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Fallback voor oude dashboard route (Breeze redirect)
Route::redirect('/dashboard', '/planner')->name('dashboard');

// Auth
require __DIR__ . '/auth.php';
