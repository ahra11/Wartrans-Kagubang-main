<?php

use App\Http\Controllers\GrantAid\GrantAidController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->name('grant-aids.')->group(function () {

    Route::get('/grant-aids', [GrantAidController::class, 'index'])->name('index');
    Route::get('/grant-aids/create', [GrantAidController::class, 'create'])->name('create');
    Route::post('/grant-aids', [GrantAidController::class, 'store'])->name('store');

    Route::get('/grant-aids/{grant_aid:id}/edit', [GrantAidController::class, 'edit'])->name('edit');
    Route::put('/grant-aids/{grant_aid:id}', [GrantAidController::class, 'update'])->name('update');
    Route::delete('/grant-aids/{grant_aid:id}', [GrantAidController::class, 'destroy'])->name('destroy');
});