<?php

use App\Http\Controllers\Farmers\FarmerPasswordController;
use App\Http\Controllers\Farmers\ProfileController;
use App\Http\Controllers\Farmers\FarmersController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Farmers\DonwloadFarmerKTPFileController;
use App\Http\Controllers\Farmers\DonwloadFarmerKKFileController;


Route::get('/farmers/profile', [ProfileController::class, 'index'])->middleware('auth:sanctum')->name('farmers.profile.index');

Route::get('/farmers', [FarmersController::class, 'index'])->middleware('auth:sanctum')->name('farmers.index');
Route::get('/farmers/select', [FarmersController::class, 'select'])->middleware('auth:sanctum')->name('farmers.select');
Route::get('/farmers/create', [FarmersController::class, 'create'])->middleware('auth:sanctum')->name('farmers.create');
Route::post('/farmers', [FarmersController::class, 'store'])->middleware('auth:sanctum')->name('farmers.store');
Route::get('/farmers/recapitulations', [FarmersController::class, 'recapitulationsExcel'])->name('farmers.export');

Route::get('/farmers/{farmer:uuid}', [FarmersController::class, 'show'])->name('farmers.show');
Route::get('/farmers/aprove/{farmer:uuid}', [FarmersController::class, 'aprove'])->name('farmers.aprove');

Route::get('/farmers/{farmer:uuid}/edit', [FarmersController::class, 'edit'])->middleware('auth:sanctum')->name('farmers.edit');
Route::put('/farmers/{farmer}', [FarmersController::class, 'update'])->middleware('auth:sanctum')->name('farmers.update');
Route::delete('/farmers/{farmer}', [FarmersController::class, 'destroy'])->middleware('auth:sanctum')->name('farmers.destroy');

Route::put('/farmers/{farmer}/password', [FarmerPasswordController::class, 'update'])->middleware('auth:sanctum')->name('farmers-password.update');

Route::get('/farmers/ktp/{farmer:uuid}/media', [DonwloadFarmerKTPFileController::class, 'show'])->name('farmers.media.ktp.show');
Route::get('/farmers/kk/{farmer:uuid}/media', [DonwloadFarmerKKFileController::class, 'show'])->name('farmers.media.kk.show');
