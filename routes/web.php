<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::post('/api/products', [ProductController::class, 'index']);
