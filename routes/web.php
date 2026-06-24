<?php

use App\Http\Controllers\POSController;
use Illuminate\Support\Facades\Route;


Route::get('/', [POSController::class, 'index']);
Route::post('/products/add', [POSController::class, 'store']);
Route::delete('/products/{id}', [POSController::class, 'destroy'])-> name('products.destroy');;