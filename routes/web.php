<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('items', ItemController::class);

Route::get('/categories', [PageController::class, 'categories'])->name('categories');
Route::get('/reports', [PageController::class, 'reports'])->name('reports');
Route::get('/settings', [PageController::class, 'settings'])->name('settings');
