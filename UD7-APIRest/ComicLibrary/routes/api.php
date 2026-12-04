<?php

use App\Http\Controllers\Api\V1\ComicController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Http\Request;

Route::prefix('v1')->group(function () {
    Route::get('/ping', fn () => ['status' => 'online']);
    Route::apiResource('comics', ComicController::class)->only(['index', 'show']);
    Route::get('/client/status', fn () => ['ok'=>true])->middleware('client.check');
    Route::get('/limited', fn () => ['ok'=>true])->middleware('throttle:3,1');
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::post('/auth/credentials', [AuthController::class, 'credentials'])->middleware('throttle:5,1');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/user', fn (Request $request) => ['data' => $request->user()->only(['id', 'name', 'email'])])->middleware('auth:sanctum');
    Route::get('/basic/profile', fn () => ['data' => \Illuminate\Support\Facades\Auth::guard('web')->user()->only(['id', 'name', 'email'])])->middleware(['throttle:10,1', \App\Http\Middleware\AuthenticateOnceBasic::class]);
});
