<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

Route::get('/', [SiteController::class, 'home']);
Route::get('/about', [SiteController::class, 'about']);
Route::get('/skills', [SiteController::class, 'skills']);
Route::get('/portfolio', [SiteController::class, 'portfolio']);
Route::get('/contact_me', [SiteController::class, 'contact_me']);
