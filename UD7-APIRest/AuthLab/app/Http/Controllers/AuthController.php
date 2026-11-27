<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function store(CreateUserRequest $request)
    {
        $user = User::create($request->validated());
        return (new UserResource($user))->response()->setStatusCode(201);
    }
    public function checkCredentials(LoginRequest $request)
{
    if (!Auth::guard('web')->once($request->validated())) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
    return new UserResource(Auth::guard('web')->user());
}
public function loginUser(LoginRequest $request)
{
    if (!Auth::guard('web')->once($request->validated())) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $user = Auth::guard('web')->user();
    $token = $user->createToken('authlab', ['profile:read'], now()->addHour());

    return response()->json([
        'token' => $token->plainTextToken,
        'token_type' => 'Bearer',
    ]);
}
}
