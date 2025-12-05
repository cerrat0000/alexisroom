<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\{
    ApartmentController,
    OwnerController,
    ClientController
};
use App\Models\{Apartment, Owner, Client};

// Página principal pública
Route::get('/', fn() => view('welcome'));

// Dashboard (por defecto de Breeze)
Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Grupo protegido por autenticación
Route::middleware('auth')->group(function () {

    // --- Perfil de usuario autenticado ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/quienes-somos', function () {
            return view('quienes-somos');
        })->name('quienes');

    // --- Panel de administración ---
    Route::prefix('admin')->name('admin.')->group(function () {

        // Página principal del panel admin
        Route::get('/', function () {
            return view('admin.index', [
                'stats' => [
                    'apartments' => Apartment::count(),
                    'owners'     => Owner::count(),
                    'clients'    => Client::count(),
                ],
            ]);
        })->name('index');

        

        // --- Departamentos ---
        Route::get('apartments',                  [ApartmentController::class, 'index'])->name('apartments.index');
        Route::get('apartments/create',           [ApartmentController::class, 'create'])->name('apartments.create');
        Route::post('apartments',                 [ApartmentController::class, 'store'])->name('apartments.store');
        Route::get('apartments/{apartment}/edit', [ApartmentController::class, 'edit'])->name('apartments.edit');
        Route::put('apartments/{apartment}',      [ApartmentController::class, 'update'])->name('apartments.update');
        Route::delete('apartments/{apartment}',   [ApartmentController::class, 'destroy'])->name('apartments.destroy');

        // --- Dueños ---
        Route::resource('owners', OwnerController::class)->except('show');

        // --- Clientes ---
        Route::resource('clients', ClientController::class)->except('show');
    });
});

require __DIR__ . '/auth.php';
