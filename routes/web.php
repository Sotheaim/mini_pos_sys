<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleItemController;
use App\Http\Controllers\POSController;


Route::get('/', [POSController::class, 'index']); // POS uses layouts.app
Route::post('/pos/add-item', [POSController::class, 'addItem']);
Route::post('/pos/remove-item/{id}', [POSController::class, 'removeItem']);
Route::post('/pos/checkout', [POSController::class, 'checkout']);

Route::get('/admin', function () {
    return view('dashboard');
});

Route::resource('branches', BranchController::class);
Route::resource('users', UserController::class)->except(['create','edit','show']);
Route::resource('categories', CategoryController::class)->except(['create','edit','show']);
Route::resource('products', ProductController::class)->except(['create','edit','show']);
Route::resource('sales', SaleController::class);
Route::resource('sale-items', SaleItemController::class);
