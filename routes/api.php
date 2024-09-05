<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/auth/register', [UserController::class, 'createUser']);
Route::post('/auth/login', [UserController::class, 'loginUser']);

Route::group(['prefix' => 'products'], function () {
    // Create a product
    Route::post('create', [ProductController::class, 'createProduct'])->name('products.create');

    // Get all products
    Route::get('/', [ProductController::class, 'getAllProducts'])->name('products.index');

    // Update a product
    Route::put('update/{id}', [ProductController::class, 'updateProduct'])->name('products.update');

    // Delete a product
    Route::delete('delete/{id}', [ProductController::class, 'deleteProduct'])->name('products.delete');
});
