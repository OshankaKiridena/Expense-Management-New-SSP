<?php

use App\Livewire\AdminLogin;
use App\Livewire\UserLogin;
use App\Livewire\AdminDashboard;
use App\Livewire\ExpenseSummary;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::redirect('/expenses', '/api/expenses');
Route::redirect('/login', '/user/login');

Route::middleware(['guest'])->group(function () {
    Route::get('/admin/login', AdminLogin::class)->name('admin.login');
    Route::get('/user/login', UserLogin::class)->name('user.login');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Authenticated & Admin Role Required)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', AdminDashboard::class)->name('admin.dashboard');
});

// User Routes (Authenticated Users only)
Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', \App\Livewire\UserDashboard::class)->name('user.dashboard');
    Route::get('/user/summary', ExpenseSummary::class)->name('user.summary');
});

// Unified Redirection Dashboard Route (standard fallback)
Route::middleware([
    'auth',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        return redirect('/user/dashboard');
    })->name('dashboard');
});