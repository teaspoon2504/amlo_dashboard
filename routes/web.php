<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Fortify;

Fortify::loginView(fn() => view('auth.login'));
Fortify::registerView(fn() => view('auth.register'));

Route::get('/', fn() => auth()->check() ? redirect('/dashboard') : redirect('/login'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'beranda'])->name('dashboard');
    Route::get('/dashboard/todo', [DashboardController::class, 'todo'])->name('dashboard.todo');
    Route::patch('/dashboard/tasks/{task}', [DashboardController::class, 'updateTask'])->name('tasks.update');
    Route::get('/dashboard/laporan', [DashboardController::class, 'laporan'])->name('dashboard.laporan');
    Route::get('/dashboard/performa', [DashboardController::class, 'performa'])->name('dashboard.performa');
    Route::get('/dashboard/jobdesc', [DashboardController::class, 'jobdesc'])->name('dashboard.jobdesc');

    // Lead only
    Route::middleware('role:lead,ho')->group(function () {
        Route::get('/dashboard/officers', [OfficerController::class, 'index'])->name('dashboard.officers');
        Route::get('/dashboard/penugasan', [OfficerController::class, 'penugasan'])->name('dashboard.penugasan');
        Route::post('/dashboard/penugasan', [OfficerController::class, 'storePenugasan'])->name('penugasan.store');
    });

    // HO only
    Route::middleware('role:ho')->group(function () {
        Route::get('/dashboard/wilayah', [WilayahController::class, 'wilayah'])->name('dashboard.wilayah');
        Route::get('/dashboard/assessment', [WilayahController::class, 'assessment'])->name('dashboard.assessment');
        Route::patch('/dashboard/assessment/{task}', [WilayahController::class, 'storeFeedback'])->name('assessment.store');
    });
});
