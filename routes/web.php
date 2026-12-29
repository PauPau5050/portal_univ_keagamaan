<?php

use App\Http\Controllers\Admin\ReligiousEventController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda/{religiousEvent}', [AgendaController::class, 'show'])->name('agenda.show');

// Autentikasi Panel Admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin (dilindungi middleware auth)
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.events.index'))->name('dashboard');
        Route::resource('events', ReligiousEventController::class)
            ->except(['show'])
            ->parameters(['events' => 'religiousEvent']);
    });
