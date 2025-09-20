<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/get-all-post', [PostController::class, 'getAllPost']);
Route::get('/post/{id}', [PostController::class, 'show']);
Route::post('/create-post', [PostController::class, 'store']);
Route::get('/get-all-product', [ProductController::class, 'getAllProduct']);
Route::post('/create-product', [ProductController::class, 'storeProduct']);
Route::get('/product/{id}', [ProductController::class, 'showProduct']);
Route::put('/update-product/{id}', [ProductController::class, 'updateProduct']);
Route::delete('/delete-product/{id}', [ProductController::class, 'destroyProduct']);
