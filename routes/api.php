<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ObjController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Quand connecté 
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);

    // Routes pour avoir un bhy CRUD 
    Route::get('/objs', [ObjController::class, 'index']);
    Route::post('/objs', [ObjController::class, 'store']);
    Route::put('/objs/{obj}', [ObjController::class, 'update']);
    Route::delete('/objs/{obj}', [ObjController::class, 'destroy']);
});
