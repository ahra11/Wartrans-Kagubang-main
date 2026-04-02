<?php

use App\Http\Controllers\FarmerGroup\FarmerGroupController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->name('farmer-groups.')->group(function () {

    
    Route::get('/farmer-groups/create', [FarmerGroupController::class, 'create'])->name('create');
    Route::post('/farmer-groups', [FarmerGroupController::class, 'store'])->name('store');

    Route::get('/farmer-groups/{farmer_group:id}/edit', [FarmerGroupController::class, 'edit'])->name('edit');
    Route::put('/farmer-groups/{farmer_group:id}', [FarmerGroupController::class, 'update'])->name('update');
    Route::delete('/farmer-groups/{farmer_group:id}', [FarmerGroupController::class, 'destroy'])->name('destroy');
});

Route::get('/farmer-groups', [FarmerGroupController::class, 'index'])->name('farmer-groups.index');