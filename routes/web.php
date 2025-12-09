<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserAdminController;

use App\Http\Controllers\AdminRouteController;
use App\Http\Controllers\WorkerRouteController;

// ===============================
// PUBLIC (keleivio tvarkaraštis)
// ===============================
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/schedule', [DashboardController::class, 'index'])->name('schedule');
Route::get('/dashboard/modal/{id}', [DashboardController::class, 'modal'])->name('dashboard.modal');

// ===============================
// BILIETAI
// ===============================
Route::middleware('auth')->group(function () {
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');

    Route::get('/tickets', function () {
        return view('tickets.dashboard');
    })->name('tickets');
});

// ===============================
// PROFILIS
// ===============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===============================
// ADMIN ROUTES
// ===============================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // ADMIN kelias: /admin/routes/{season}
    Route::get('/routes/{season?}', [AdminRouteController::class, 'index'])
        ->name('admin.routes.index')
        ->where('season', 'winter|summer');

    Route::get('/routes/{season}/{route}/edit', [AdminRouteController::class, 'edit'])
        ->where('season', 'winter|summer')
        ->where('route', '[0-9]+')
        ->name('admin.routes.edit');

    Route::put('/routes/{season}/{route}', [AdminRouteController::class, 'update'])
        ->where('season', 'winter|summer')
        ->where('route', '[0-9]+')
        ->name('admin.routes.update');

    // Vartotojai
    Route::get('/users', [UserAdminController::class, 'index'])->name('admin.users');
    Route::post('/users/{user}/role', [UserAdminController::class, 'updateRole'])->name('admin.users.role');
    Route::post('/users/{user}/active', [UserAdminController::class, 'active'])->name('admin.users.active');
    Route::delete('/users/{user}', [UserAdminController::class, 'destroy'])->name('admin.users.destroy');
});

// ===============================
// WORKER ROUTES
// ===============================
Route::middleware(['auth', 'worker'])->prefix('worker')->group(function () {

    Route::get('/routes/{season}', [WorkerRouteController::class, 'index'])
        ->name('worker.routes.index');

    Route::get('/routes/{season}/create', [WorkerRouteController::class, 'create'])
        ->name('worker.routes.create');

    Route::post('/routes/{season}', [WorkerRouteController::class, 'store'])
        ->name('worker.routes.store');

    Route::get('/routes/{season}/{route}/edit', [WorkerRouteController::class, 'edit'])
        ->where('route', '[0-9]+')
        ->name('worker.routes.edit');

    Route::put('/routes/{season}/{route}', [WorkerRouteController::class, 'update'])
        ->where('route', '[0-9]+')
        ->name('worker.routes.update');

});

require __DIR__ . '/auth.php';
