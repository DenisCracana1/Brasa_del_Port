<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DiningTableController;
use App\Http\Controllers\Admin\DishController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web pública (visitants, sense iniciar sessió)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/carta', [PublicController::class, 'menu'])->name('menu');

// Reserves: visitants i clients registrats
Route::get('/reserves', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reserves', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reserves/confirmacio/{locator}', [ReservationController::class, 'confirmation'])->name('reservations.confirmation');

/*
|--------------------------------------------------------------------------
| Després del login: cada rol va a la seva zona
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return request()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('profile.edit');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Zona de l'usuari autenticat
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/les-meves-reserves', [ReservationController::class, 'mine'])->name('reservations.mine');
});

/*
|--------------------------------------------------------------------------
| Zona d'administració: /admin/... (només rol admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Carta i clients
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('dishes', DishController::class)->except('show');
    Route::resource('clients', ClientController::class)->only(['index', 'edit', 'update', 'destroy']);

    // Taules, torns i reserves
    Route::resource('tables', DiningTableController::class)->except('show');
    Route::resource('shifts', ShiftController::class)->except('show');
    Route::get('reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
});

require __DIR__.'/auth.php';
