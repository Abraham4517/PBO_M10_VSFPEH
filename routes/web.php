<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\PerlengkapanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('equipments.index'));

Route::resource('equipments', EquipmentController::class);
Route::resource('categories', CategoryController::class)->only(['index', 'destroy']);

Route::get('/perlengkapan', [PerlengkapanController::class, 'index'])->name('perlengkapan.index');
Route::get('/perlengkapan/create', [PerlengkapanController::class, 'create'])->name('perlengkapan.create');
Route::post('/perlengkapan', [PerlengkapanController::class, 'store'])->name('perlengkapan.store');
Route::get('/perlengkapan/{kode}', [PerlengkapanController::class, 'show'])->name('perlengkapan.show');
Route::get('/perlengkapan/{kode}/edit', [PerlengkapanController::class, 'edit'])->name('perlengkapan.edit');
Route::put('/perlengkapan/{kode}', [PerlengkapanController::class, 'update'])->name('perlengkapan.update');
Route::delete('/perlengkapan/{kode}', [PerlengkapanController::class, 'destroy'])->name('perlengkapan.destroy');

?>