<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard.index'));
Route::get('/dashboard', DashboardController::class)->name('dashboard.index');
