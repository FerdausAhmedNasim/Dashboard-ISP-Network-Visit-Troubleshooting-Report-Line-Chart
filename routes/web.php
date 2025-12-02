<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\StatusChangeController;
use App\Http\Controllers\TechnesianListController;
use App\Http\Controllers\TechnicianAssignController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;

// সাধারণ homepage
Route::get('/', function () {
    return view('welcome');
});


// User Dashboard (login প্রয়োজন)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
});

// Admin routes (only admin or super-admin)
Route::prefix('admin')->middleware(['auth', 'role:admin,super-admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

// Super Admin (strict)  go to super-admin/dashboard.blade.php
Route::prefix('super-admin')->middleware(['auth', 'role:super-admin'])->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('super.dashboard');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Save Form Data
Route::post('/report/save', [ReportController::class, 'store'])->name('report.save');
// Print Page
Route::get('/report/print/{id}', [ReportController::class, 'print'])->name('report.print');
Route::get('/reports', [ReportController::class, 'index']);
Route::get('/admin', function () {
    return view('admin.index');
});


// super-admin/dashboard
Route::get('/super-admin/dashboard', [SuperAdminDashboardController::class, 'index']);


// status-change.blade.php রুট
Route::resource('status-change', StatusChangeController::class);
Route::get('/status-change/{id}/send-mail', [StatusChangeController::class, 'sendMail'])
    ->name('technicians.sendMail');

Route::get('/status-change-history', [StatusChangeController::class, 'indextoo'])
    ->name('status-change.history');    

Route::post('/reports/{id}/status-update', [ReportController::class, 'updateStatus']);


Route::resource('technicians', TechnicianController::class);
Route::get('technicians/{id}/send-mail', [TechnicianController::class, 'sendMail'])->name('technicians.sendMail');
Route::get('/send-mail/{report}/{technician}', [MailController::class, 'sendMail']);


Route::get('/assign-technician/{report_id}/{technician_id}', [TechnicianAssignController::class, 'assignTechnician']);

// Route::get('/ticket-check', [ReportController::class, 'ticketCheckPage']); // Blade page
// Route::post('/ticket-check/search', [ReportController::class, 'searchTicket']); // AJAX call

Route::get('/ticket-check/{ticketId}', [ReportController::class, 'ticketCheck']);
Route::view('/ticket-check', 'ticket-check');

Route::post('/send-feedback', [ReportController::class, 'sendFeedback']);


require __DIR__ . '/auth.php';
