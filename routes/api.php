<?php

use App\Http\Controllers\DiscountController;
use App\Http\Controllers\ShareRevenueController;
use Illuminate\Support\Facades\Route;

Route::post('/hitung-diskon', [DiscountController::class, 'calculate']);
Route::post('/calculate-share-revenue', [ShareRevenueController::class, 'calculate']);
