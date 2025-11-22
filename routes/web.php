<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;      // Controller Dashboard
use App\Http\Controllers\ProfileController;   // Controller Profil

Route::get('/', function () {
    return view('welcome');
});

// Route Bawaan Breeze
require __DIR__.'/auth.php';

// Group Route yang butuh Login
Route::middleware(['auth'])->group(function () {

    // 1. Dashboard Utama (Home)
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // 2. Redirect dashboard ke home (biar gak error 404)
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');

    // 3. Route Profil & Skill
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/skills', [ProfileController::class, 'updateSkills'])->name('profile.skills.update'); // Update Skill
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});