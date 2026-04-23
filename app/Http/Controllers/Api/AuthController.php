<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginUserRequest $request)
{
    $credentials = $request->only(['email', 'password']);

    // Попробуйте вывести данные, чтобы увидеть, что реально приходит в контроллер
    // \Log::info($credentials); 

    if (!Auth::attempt($credentials)) {
        return response()->json([
            'message' => 'incorrect email or password',
            'debug_email' => $request->email // Временно для отладки
        ], 401);
    }

    $user = Auth::user();

    return response()->json([
        'user' => $user,
        'token' => $user->createToken("Token: {$user->name}")->plainTextToken,
    ]);
}


}
