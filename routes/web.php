<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

/* Middleware */
Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::get('admin', [AdminController::class, 'index'])->name('admin.index');
    Route::resource('autor', AutorController::class)->only(['index', 'create', 'store']);
    Route::resource('libro', LibroController::class)->only(['index', 'create', 'store']);
});
