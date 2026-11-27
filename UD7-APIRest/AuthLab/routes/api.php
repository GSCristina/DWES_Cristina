<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthenticateOnceBasic;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::post('/create', [AuthController::class, 'store'])->middleware('throttle:5,1');
Route::post('/credentials', [AuthController::class, 'checkCredentials'])
    ->middleware('throttle:5,1');
    Route::get('/basic/profile', fn () => new UserResource(Auth::guard('web')->user()))
    ->middleware(['throttle:10,1', AuthenticateOnceBasic::class]);
Route::post('/login', [AuthController::class, 'loginUser'])
    ->middleware('throttle:5,1');
Route::get('/user', function (Request $request) {
    return new UserResource($request->user());
})->middleware('auth:sanctum');