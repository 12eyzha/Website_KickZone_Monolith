<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SparringController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthManualController;
use Illuminate\Support\Facades\Route;

// Redirect root
Route::get('/', fn () => redirect()->route('dashboard'));

// ===== AUTH =====
Route::get('/login', [AuthManualController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthManualController::class, 'login']);

Route::get('/register', [AuthManualController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthManualController::class, 'register']);

Route::post('/logout', [AuthManualController::class, 'logout'])->name('logout');

// ===== PUBLIC =====
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/events', [EventController::class, 'index'])->name('events');
Route::get('/events/{id}', [EventController::class, 'show'])->name('event.show');

// ===== EVENT PAYMENT =====
Route::get('/events/{id}/payment', [EventController::class, 'payment'])
    ->middleware('auth')
    ->name('event.payment');

Route::post('/events/{id}/pay', [EventController::class, 'pay'])
    ->middleware('auth')
    ->name('event.pay');

// ===== SPARRING =====
Route::get('/sparring-club', [SparringController::class, 'index'])->name('sparring-club');

Route::post('/sparring/search', [SparringController::class, 'search'])
    ->name('sparring.search');

Route::post('/sparring/{id}/join', [SparringController::class, 'join'])
    ->middleware('auth')
    ->name('sparring.join');

// ===== CONTACT =====
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// ===== EVENT REGISTER (LEGACY / OPTIONAL) =====
Route::post('/events/{id}/register', [EventController::class, 'register'])
    ->middleware('auth')
    ->name('event.register');
