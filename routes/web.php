<?php

use App\Http\Controllers\BoardsController;
use App\Http\Controllers\InventoryTransactionsController;
use App\Http\Controllers\LocationsController;
use App\Http\Controllers\MaterialsController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/boards', [BoardsController::class, 'index'])->name('boards.index');
    Route::get('/boards/export/excel', [BoardsController::class, 'export'])->name('boards.export');
    Route::get('/boards/create', [BoardsController::class, 'create'])->name('boards.create');
    Route::post('/boards', [BoardsController::class, 'store'])->name('boards.store');
    Route::get('/boards/scan/qr', [BoardsController::class, 'scan'])->name('boards.scan');
    Route::get('/boards/lookup/qr', [BoardsController::class, 'lookup'])->name('boards.lookup');
    Route::get('/boards/{board}', [BoardsController::class, 'show'])->name('boards.show');
    Route::get('/boards/{board}/qr-label', [BoardsController::class, 'qrLabel'])->name('boards.qr-label');
    Route::get('/boards/{board}/edit', [BoardsController::class, 'edit'])->name('boards.edit');
    Route::put('/boards/{board}', [BoardsController::class, 'update'])->name('boards.update');
    Route::delete('/boards/{board}', [BoardsController::class, 'destroy'])->name('boards.destroy');

    Route::get('/inventory-transactions', [InventoryTransactionsController::class, 'index'])->name('inventory-transactions.index');
    Route::get('/inventory-transactions/export/excel', [InventoryTransactionsController::class, 'export'])->name('inventory-transactions.export');
    Route::get('/inventory-transactions/create', [InventoryTransactionsController::class, 'create'])->name('inventory-transactions.create');
    Route::post('/inventory-transactions', [InventoryTransactionsController::class, 'store'])->name('inventory-transactions.store');
    Route::get('/inventory-transactions/{inventoryTransaction}', [InventoryTransactionsController::class, 'show'])->name('inventory-transactions.show');

    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UsersController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UsersController::class, 'update'])->name('users.update');

    Route::get('/materials', [MaterialsController::class, 'index'])->name('materials.index');
    Route::get('/materials/create', [MaterialsController::class, 'create'])->name('materials.create');
    Route::post('/materials', [MaterialsController::class, 'store'])->name('materials.store');
    Route::get('/materials/{material}/edit', [MaterialsController::class, 'edit'])->name('materials.edit');
    Route::put('/materials/{material}', [MaterialsController::class, 'update'])->name('materials.update');
    Route::patch('/materials/{material}/toggle-active', [MaterialsController::class, 'toggleActive'])->name('materials.toggle-active');

    Route::get('/locations', [LocationsController::class, 'index'])->name('locations.index');
    Route::get('/locations/create', [LocationsController::class, 'create'])->name('locations.create');
    Route::post('/locations', [LocationsController::class, 'store'])->name('locations.store');
    Route::get('/locations/{location}/edit', [LocationsController::class, 'edit'])->name('locations.edit');
    Route::put('/locations/{location}', [LocationsController::class, 'update'])->name('locations.update');
    Route::patch('/locations/{location}/toggle-active', [LocationsController::class, 'toggleActive'])->name('locations.toggle-active');
});

require __DIR__.'/auth.php';
