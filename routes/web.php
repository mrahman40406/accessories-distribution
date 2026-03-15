<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccessoryController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('session.auth')->group(function () {
    Route::get('/', [AccessoryController::class, 'index'])->name('accessories.index');
    Route::get('/accessories/create', [AccessoryController::class, 'create'])->name('accessories.create');
    Route::post('/accessories', [AccessoryController::class, 'store'])->name('accessories.store');
    Route::post('/accessories/master', [AccessoryController::class, 'storeAccessory'])->name('accessories.master.store');
    Route::get('/accessories/search', [AccessoryController::class, 'search'])->name('accessories.search');
    Route::get('/accessories/export-excel', [AccessoryController::class, 'exportExcel'])->name('accessories.export-excel');
    Route::get('/accessories/export-pdf', [AccessoryController::class, 'exportPdf'])->name('accessories.export-pdf');
    Route::get('/accessories/{id}/edit', [AccessoryController::class, 'edit'])->name('accessories.edit');
    Route::put('/accessories/{id}', [AccessoryController::class, 'update'])->name('accessories.update');
    Route::get('/accessories/{id}', [AccessoryController::class, 'show'])->name('accessories.show');
    Route::get('/accessories/{id}/print', [AccessoryController::class, 'printVoucher'])->name('accessories.print');
    Route::delete('/accessories/{id}', [AccessoryController::class, 'destroy'])->name('accessories.destroy');
});