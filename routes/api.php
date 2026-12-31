<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('products', ProductController::class);
use App\Models\Category;

Route::get('/categories', function () {
    return response()->json([
        'success' => true,
        'data' => Category::all(),
    ]);
});
