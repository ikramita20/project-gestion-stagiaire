<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StagiaireController;
use App\Http\Controllers\ProfileController;

Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.submit');
Route::get('/generate-admin', [AuthController::class, 'generateAdmin'])->name('generate.admin');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StagiaireController::class, 'index'])->name('dashboard');
    
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('profile');
        Route::put('/update', [ProfileController::class, 'update'])->name('profile.update');
    });
    
    Route::prefix('stagiaire')->group(function () {
        Route::get('/ajouter', [StagiaireController::class, 'create'])->name('stagiaire.create');
        Route::post('/store', [StagiaireController::class, 'store'])->name('stagiaire.store');
        
        Route::get('/search', [StagiaireController::class, 'search'])->name('stagiaire.search');
        
        Route::get('/show/{id}', [StagiaireController::class, 'show'])->name('stagiaire.show');
        Route::get('/edit/{id}', [StagiaireController::class, 'edit'])->name('stagiaire.edit');
        Route::put('/update/{id}', [StagiaireController::class, 'update'])->name('stagiaire.update');
        Route::delete('/delete/{id}', [StagiaireController::class, 'destroy'])->name('stagiaire.delete');
        
        Route::post('/{id}/absences', [StagiaireController::class, 'storeAbsence'])->name('absence.store');
        Route::post('/{id}/payments', [StagiaireController::class, 'storePayment'])->name('payment.store');
        Route::delete('/absences/{absence}', [StagiaireController::class, 'deleteAbsence'])->name('absence.delete');
        Route::delete('/payments/{payment}', [StagiaireController::class, 'deletePayment'])->name('payment.delete');
    });
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});