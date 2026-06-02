<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ngecek kalo email atawa pw-nya ada apa ndak
        if(!Auth::attempt(($request->only('email', 'password')))){
            throw ValidationException::withMessages([
                'email' => 'Email atau Password Salah!',
            ]);
        }

        // kalo ini generate ke API token biar bisa disimpen ke asyncstorage-nya
        $user = Auth::user();
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Logout Success'
        ]);
    }
}
