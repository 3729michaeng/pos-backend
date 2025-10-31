<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\OrderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});


Route::prefix('menu')->group(function () {
    Route::get('/', [MenuItemController::class, 'displayMenu']);
    Route::post('/', [MenuItemController::class, 'createMenu']);
    Route::put('/{id}', [MenuItemController::class, 'updateMenu']);
    Route::delete('/{id}', [MenuItemController::class, 'removeMenu']);
});

Route::prefix('order')->group(function(){
    Route::get('/', [OrderController::class, 'displayOrder']);
    Route::post('/', [OrderController::class, 'createOrder']);
    Route::put('/{id}', [OrderController::class, 'updateOrder']);
});