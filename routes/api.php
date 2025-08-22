<?php

use App\Http\Controllers\API\IdeaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ideas', [IdeaController::class, 'index']);
Route::post('/ideas', [IdeaController::class, 'store']);

Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API is working'
    ]);
});