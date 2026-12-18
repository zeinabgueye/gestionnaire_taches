<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('products/export', [ProductController::class, 'export'])->name('products.export');
Route::middleware('auth')->group(function () {
    // resource() crée d'un coup les routes index, create, store, edit, update, destroy
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
});
