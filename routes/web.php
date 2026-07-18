<?php
use App\Http\Controllers\EquipoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
Route::inertia('/', 'Welcome')->name('home');
Route::resource('clientes', ClienteController::class);
Route::resource('equipos', EquipoController::class);
Route::get('equipos', [EquipoController::class, 'index'])->name('equipos.index');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
