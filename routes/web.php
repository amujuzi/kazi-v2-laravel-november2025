<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Dev Login Routes
Route::get('/dev/login', [App\Http\Controllers\DevLoginController::class, 'show'])->name('dev.login');
Route::post('/dev/login', [App\Http\Controllers\DevLoginController::class, 'login'])->name('dev.login.submit');

// Auth Routes (using built-in Laravel auth routes if installed, or custom)
// Since we didn't install laravel/ui or breeze, we need to manually add login routes or use the dev login for now.
// For this implementation plan, we are relying on Dev Login as the primary method for now until Shibboleth is integrated.
Route::get('/login', [App\Http\Controllers\DevLoginController::class, 'show'])->name('login');
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::resource('daily-activities', App\Http\Controllers\DailyActivityController::class);
    Route::resource('lockouts', App\Http\Controllers\LockoutController::class);
    Route::resource('building-visitors', App\Http\Controllers\BuildingVisitorController::class);
    Route::resource('student-guests', App\Http\Controllers\StudentGuestController::class);
    Route::resource('service-requests', App\Http\Controllers\ServiceRequestController::class);
    Route::resource('vehicle-activities', App\Http\Controllers\VehicleActivityController::class);
    Route::resource('space-checks', App\Http\Controllers\SpaceCheckController::class);
    Route::resource('rover-patrols', App\Http\Controllers\RoverPatrolController::class);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('home'); // Redirect to home or specific admin dashboard
    })->name('admin.dashboard');
    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::resource('posts', App\Http\Controllers\PostController::class);
    Route::resource('shifts', App\Http\Controllers\ShiftController::class);
});
