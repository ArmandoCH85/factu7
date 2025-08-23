<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your module. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Modules\Leads\Http\Controllers\LeadController;

Route::middleware(['auth', 'locked.tenant'])->prefix('leads')->group(function() {
    Route::get('/', [LeadController::class, 'index'])->name('leads.index');
    Route::get('/create', [LeadController::class, 'create'])->name('leads.create');
    Route::post('/', [LeadController::class, 'store'])->name('leads.store');
    Route::get('/{lead}', [LeadController::class, 'show'])->name('leads.show');
    Route::get('/{lead}/edit', [LeadController::class, 'edit'])->name('leads.edit');
    Route::put('/{lead}', [LeadController::class, 'update'])->name('leads.update');
    Route::delete('/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');
    
    // Rutas adicionales
    Route::get('/api/stats', [LeadController::class, 'stats'])->name('leads.stats');
});