<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Http\Requests\{RegisterRequest,LoginRequest};
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
class AuthController extends Controller {
    public function register(RegisterRequest $request) {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        return response()->json(['data'=>User::create($data)->only(['id','name','email'])],201);
    }
    public function credentials(LoginRequest $request) {
        if (!Auth::guard('web')->once($request->validated())) {
            return response()->json(['message'=>'Invalid credentials'],401);
        }
        return response()->json(['data'=>Auth::guard('web')->user()->only(['id','name','email'])]);
    }
    public function login(LoginRequest $request) {
        if (!Auth::guard('web')->once($request->validated())) {
            return response()->json(['message'=>'Invalid credentials'],401);
        }
        $token = Auth::guard('web')->user()->createToken('comics',['comics:write'],now()->addHour());
        return response()->json(['token'=>$token->plainTextToken,'token_type'=>'Bearer']);
    }
    public function logout(Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message'=>'Token revocado. Inicia sesión para generar otro.']);
}
public function logoutAll(Request $request) {
    $request->user()->tokens()->delete();
    return response()->json(['message'=>'Todos los tokens revocados. Inicia sesión de nuevo.']);
}
}