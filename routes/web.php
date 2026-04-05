<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\Admin\AdminAttendanceController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Custom Registration untuk Ketua
Route::get('/register-ketua', [RegisterController::class, 'showRegistrationForm'])
    ->name('register.ketua');
Route::post('/register-ketua', [RegisterController::class, 'register'])
    ->name('register.ketua.store');

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Team Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::get('/team/create', [TeamController::class, 'create'])->name('team.create');
    Route::post('/team', [TeamController::class, 'store'])->name('team.store');
    Route::get('/team/show', [TeamController::class, 'show'])->name('team.show');
    Route::put('/team/update', [TeamController::class, 'update'])->name('team.update');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/team/{team}', [App\Http\Controllers\Admin\AdminController::class, 'show'])->name('team.show');
    Route::post('/team/{team}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approve'])->name('team.approve');
    Route::post('/team/{team}/reject', [App\Http\Controllers\Admin\AdminController::class, 'reject'])->name('team.reject');

    // Absensi Routes
    Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('attendance');
    Route::get('/attendance/pdf', [AdminAttendanceController::class, 'exportPdf'])->name('attendance.pdf');
    Route::get('/attendance/excel', [AdminAttendanceController::class, 'exportExcel'])->name('attendance.excel');
    Route::post('/attendance/team/{team}', [AdminAttendanceController::class, 'updateTeamAttendance'])->name('attendance.team.update');
    Route::post('/attendance/member/{member}/update', [AdminAttendanceController::class, 'updateMemberAttendance'])->name('attendance.member.update');
});

//absensi terbaru
Route::middleware(['auth'])->group(function () {
    // simpan absensi
    Route::post('/absensi', [AttendanceController::class, 'store'])->name('absensi.store');
});





// profile routes




// Profile Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});

require __DIR__ . '/auth.php';
