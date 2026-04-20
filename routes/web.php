<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerchantController;
use Illuminate\Support\Facades\Route;

Route::get('/',          [HomeController::class, 'index']);
Route::get('/merchants', [MerchantController::class, 'index']);
Route::get('/compare',   [CompareController::class, 'index']);

Route::get('/api/search',     [ApiController::class, 'search']);
Route::get('/api/stats',      [ApiController::class, 'stats']);
Route::get('/api/banks',      [ApiController::class, 'banks']);
Route::get('/api/top-offers', [ApiController::class, 'topOffers']);
