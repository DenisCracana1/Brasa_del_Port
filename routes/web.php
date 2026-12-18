<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DishController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web pública (visitants, sense iniciar sessió)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/carta', [PublicController::class, 'menu'])->name('menu');
Route::get('/reserves', [PublicController::class, 'reservations'])->name('reservations');

/*
|--------------------------------------------------------------------------
| Després del login: cada rol va a la seva zona
|--------------------------------------------------------------------------
| Breeze redirigeix a route('dashboard') després del login i del registre.
*/
Route::get('/dashboard', function () {
    return request()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('profile.edit');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Perfil propi (qualsevol usuari autenticat)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Zona d'administració: /admin/... (només rol admin)
|--------------------------------------------------------------------------
| 'auth'  → si no has iniciat sessió, et porta al login
| 'admin' → si no ets admin, error 403
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('dishes', DishController::class)->except('show');
    Route::resource('clients', ClientController::class)->only(['index', 'edit', 'update', 'destroy']);
});

require __DIR__.'/auth.php';
