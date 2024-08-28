<?php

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

Route::middleware('auth:sanctum')->prefix('cart')->group(function () {
    Route::post('add/{product_id}', [CartController::class, 'addItemToCart']);
    Route::post('add-with-qty/{product_id}/{qty}', [CartController::class, 'addItemToCartWithQty']);
    Route::post('remove/{product_id}', [CartController::class, 'removeCartItem']);
    Route::post('clear', [CartController::class, 'clearCartItems']);
    Route::post('increment/{product_id}', [CartController::class, 'increamentQuantityToCartItem']);
    Route::post('decrement/{product_id}', [CartController::class, 'decreamentQuantityToCartItem']);
    Route::get('items', [CartController::class, 'getCartItemsFromCookie']);
    Route::get('total', [CartController::class, 'calculateGrandtotal']);
});
