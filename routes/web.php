<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Farmers\FarmersGuestController;
use App\Http\Controllers\BerandaController; // <-- Pastikan ini ditambahkan

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

include_once __DIR__ . '/web/user.php';
include_once __DIR__ . '/web/farmers.php';
include_once __DIR__ . '/web/grantAid.php';
include_once __DIR__ . '/web/farmerGroup.php';
include_once __DIR__ . '/web/farmerGrantAid.php';

// Route Utama (Landing Page Publik)
Route::get('/', [BerandaController::class, 'index'])->name('beranda.publik');

Route::get('/login-admin', function () {
    return view('auth.login-admin');
})->name('login-admin');

Route::get('/register-farmer', function () {
    return view('guest.register-farmer');
})->name('register-farmer');

Route::post('/register-farmer', [FarmersGuestController::class, 'store'])->name('register-farmer.store');

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index')->middleware('auth:sanctum');

Route::get('/reset-password-admin', function () {
    \App\Models\User::where('email', 'admin@admin.com')->update(['password' => bcrypt('rahasia123')]);
    return 'Password admin berhasil direset menjadi rahasia123!';
});
