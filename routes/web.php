<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrainController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\TicketController;

// Pagrindinis puslapis – tvarkaraštis
Route::get('/', [TicketController::class, 'index']);
Route::get('/dashboard/modal/{id}', [TicketController::class, 'modal'])->name('dashboard.modal');


// Prisijungusio vartotojo bilietų užsakymas/atšaukimas
Route::middleware(['auth'])->group(function () {
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
});

// tickets (prisijungusiam vartotojui)
Route::get('/tickets', function () {
    return view('tickets.dashboard');
})->middleware(['auth', 'verified'])->name('tickets');

// Profile redagavimas
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Traukiniai / Reisas – tik adminui
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('routes', RouteController::class);
    // Automatiškai turėsi šiuos vardinius maršrutus:
    // routes.index    -> GET /routes
    // routes.create   -> GET /routes/create
    // routes.store    -> POST /routes
    // routes.edit     -> GET /routes/{route}/edit
    // routes.update   -> PUT/PATCH /routes/{route}
    // routes.destroy  -> DELETE /routes/{route}
});

require __DIR__.'/auth.php';
