<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::resource('agenda', App\Http\Controllers\AgendaController::class)->middleware('auth');
Route::get('/agenda-cetak', [App\Http\Controllers\AgendaController::class, 'cetak'])->middleware('auth');

