<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DetectionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/detection', [DetectionController::class, 'index'])->name('detection.index');
Route::post('/detection', [DetectionController::class, 'analyze'])->name('detection.analyze');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
// Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/patients', [AdminController::class, 'patients'])->name('admin.patients');
    Route::post('/admin/patients', [AdminController::class, 'storePatient'])->name('admin.patients.store');
    Route::get('/admin/screenings', [AdminController::class, 'historyScreening'])->name('admin.history_screenings');
    Route::get('/admin/screenings/export-pdf', [AdminController::class, 'exportPDF'])->name('admin.history_screenings.export_pdf');
    Route::get('/admin/screenings/export-excel', [AdminController::class, 'exportExcel'])->name('admin.history_screenings.export_excel');
    
    // Manage Admins CRUD
    Route::resource('/admin/manage-admins', \App\Http\Controllers\ManageAdminController::class)->names([
        'index' => 'admin.manage_admins.index',
        'create' => 'admin.manage_admins.create',
        'store' => 'admin.manage_admins.store',
        'edit' => 'admin.manage_admins.edit',
        'update' => 'admin.manage_admins.update',
        'destroy' => 'admin.manage_admins.destroy',
    ]);
});
