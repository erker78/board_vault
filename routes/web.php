<?php

use App\Http\Controllers\MaterialsController;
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
    Route::get('/materials', [MaterialsController::class, 'index'])->name('materials.index');
    Route::get('/materials/create', [MaterialsController::class, 'create'])->name('materials.create');
    Route::post('/materials', [MaterialsController::class, 'store'])->name('materials.store');
    Route::get('/materials/{material}/edit', [MaterialsController::class, 'edit'])->name('materials.edit');
    Route::put('/materials/{material}', [MaterialsController::class, 'update'])->name('materials.update');
    Route::patch('/materials/{material}/toggle-active', [MaterialsController::class, 'toggleActive'])->name('materials.toggle-active');
});

require __DIR__.'/auth.php';
