<?php

use App\Http\Controllers\DiscountController;
use Illuminate\Support\Facades\Route;

Route::post('/hitung-diskon', [DiscountController::class, 'calculate']);
