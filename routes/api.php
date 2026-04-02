<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Farmers;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/farmers', function (Request $request, Farmers $farmer) {
    return $request->farmers();
})->middleware('auth:sanctum');

Route::get('/grant-aids', function (Request $request) {
    return $request->grantAids();
})->middleware('auth:sanctum');
