<?php

use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::post('link', [LinkController::class, 'store'])->name('link.store');
Route::get('{short_code}', [LinkController::class, 'redirect'])->name('redirect');
