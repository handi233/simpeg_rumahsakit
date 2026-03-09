<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('/', function () {
    return redirect('login');
});

//route login form
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Route logout
Route::post('/logout', function () {
    Auth::logout(); // Keluar dari auth guard
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login'); // Redirect ke login
});

//Home Dasboard
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index']);
});
