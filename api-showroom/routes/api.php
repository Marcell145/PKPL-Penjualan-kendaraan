<?php

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('/pembeli', App\Http\Controllers\Api\PembeliController::class);
Route::apiResource('/kendaraan', App\Http\Controllers\Api\KendaraanController::class);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});


// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

//Route::get('pembeli', [pembeliController::class, 'get']);
//Route::get('pembeli/{id}', [pembeliController::class, 'get by id']);
//Route::post('pembeli', [pembeliController::class, 'nambah']);
//Route::put('pembeli/{id}', [pembeliController::class, 'update']);
//Route::delete('pembeli/{id}', [pembeliController::class, 'delete']);