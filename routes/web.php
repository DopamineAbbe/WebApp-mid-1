<?php

use App\Http\Controllers\{AuthController, DashboardController, BabyController, AppointmentController, ChecklistController, HealthRecordController, ClinicController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // brute-force protection
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('babies', BabyController::class)->only(['create', 'store', 'show', 'destroy']);
    Route::post('/appointments/{id}/toggle', [AppointmentController::class, 'toggle'])->name('appointments.toggle');
    Route::get('/babies/{baby}/calendar.ics', [AppointmentController::class, 'ics'])->name('babies.ics');
    Route::post('/checklist/{id}/toggle', [ChecklistController::class, 'toggle'])->name('checklist.toggle');
    Route::post('/babies/{baby}/records', [HealthRecordController::class, 'store'])->name('records.store');
    Route::get('/clinics', [ClinicController::class, 'index'])->name('clinics');
});

Route::middleware('auth')->group(function () {
    Route::view('/feedback', 'feedback')->name('feedback');
    Route::post('/feedback', [App\Http\Controllers\AdminController::class, 'sendFeedback']);
});

// Admin area: only users with is_admin = 1
Route::middleware(['auth', App\Http\Middleware\AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    $c = App\Http\Controllers\AdminController::class;
    Route::get('/clinics', [$c, 'clinics'])->name('clinics');
    Route::post('/clinics', [$c, 'store'])->name('clinics.store');
    Route::put('/clinics/{clinic}', [$c, 'update'])->name('clinics.update');
    Route::delete('/clinics/{clinic}', [$c, 'destroy'])->name('clinics.destroy');
    Route::get('/feedback', [$c, 'feedback'])->name('feedback');
});

$ns = 'App\\Http\\Controllers\\';
Route::middleware('auth')->group(function () use ($ns) {
    Route::post('/appointments/{id}/plan', [$ns.'AppointmentController', 'plan'])->name('appointments.plan');
    Route::post('/babies/{baby}/log', [$ns.'ActivityController', 'store'])->name('log.store');
    Route::post('/babies/{baby}/log/undo', [$ns.'ActivityController', 'undo'])->name('log.undo');
    Route::post('/join', [$ns.'FamilyController', 'join'])->middleware('throttle:10,1')->name('family.join');
    Route::post('/babies/{baby}/invite', [$ns.'FamilyController', 'invite'])->name('family.invite');
    Route::delete('/babies/{baby}/family/{user}', [$ns.'FamilyController', 'remove'])->name('family.remove');
    Route::delete('/babies/{baby}/leave', [$ns.'FamilyController', 'leave'])->name('family.leave');
});
