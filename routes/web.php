
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesertaAuthController;
use App\Http\Controllers\PesertaDashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/register', [
        PesertaAuthController::class,
        'register'
    ])->name('peserta.register');

    Route::post('/register', [
        PesertaAuthController::class,
        'store'
    ])->name('peserta.register.store');

    Route::get('/login', [
        PesertaAuthController::class,
        'login'
    ])->name('peserta.login');

    Route::post('/login', [
        PesertaAuthController::class,
        'authenticate'
    ])->name('peserta.login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/peserta', [
        PesertaDashboardController::class,
        'index'
    ])->name('peserta.dashboard');

    Route::post('/logout', [
        PesertaAuthController::class,
        'logout'
    ])->name('peserta.logout');

    Route::get('/peserta/edit', [
        PesertaDashboardController::class,
        'edit'
    ])->name('peserta.edit');

    Route::put('/peserta/update', [
        PesertaDashboardController::class,
        'update'
    ])->name('peserta.update');
});
