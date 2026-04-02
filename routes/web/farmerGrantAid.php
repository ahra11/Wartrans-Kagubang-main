<?php

use App\Http\Controllers\FarmerGrantAid\FarmerGrantAidController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->name('farmer-grant-aids.')->group(function () {

    Route::get('/farmer-grant-aids', [FarmerGrantAidController::class, 'index'])->name('index');
    Route::get('/farmer-grant-aids/create', [FarmerGrantAidController::class, 'create'])->name('create');
    Route::post('/farmer-grant-aids', [FarmerGrantAidController::class, 'store'])->name('store');

    Route::get('/farmer-grant-aids/{farmer_grant_aid:id}/edit', [FarmerGrantAidController::class, 'edit'])->name('edit');
    Route::put('/farmer-grant-aids/{farmer_grant_aid:id}', [FarmerGrantAidController::class, 'update'])->name('update');
    Route::delete('/farmer-grant-aids/{farmer_grant_aid:id}', [FarmerGrantAidController::class, 'destroy'])->name('destroy');
    Route::get('/farmer-grant-aids/rekap', [FarmerGrantAidController::class, 'rekap'])->name('rekap');
    Route::get('/farmer-grant-aids/recapitulations', [FarmerGrantAidController::class, 'recapitulationsExcel'])->name('excel');
});