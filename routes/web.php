<?php

use App\Http\Controllers\ProductController;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return redirect()->route('products.index');
});

Route::resource('products', ProductController::class);
