<?php

use App\Http\Controllers\User\UserPasswordController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/users/profile', [ProfileController::class, 'index'])->middleware('auth:sanctum')->name('users.profile.index');

Route::get('/users', [UserController::class, 'index'])->middleware('auth:sanctum')->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->middleware('auth:sanctum')->name('users.create');
Route::post('/users', [UserController::class, 'store'])->middleware('auth:sanctum')->name('users.store');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('auth:sanctum')->name('users.edit');
Route::put('/users/{user}', [UserController::class, 'update'])->middleware('auth:sanctum')->name('users.update');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('auth:sanctum')->name('users.destroy');

Route::put('/users/{user}/password', [UserPasswordController::class, 'update'])->middleware('auth:sanctum')->name('users-password.update');
