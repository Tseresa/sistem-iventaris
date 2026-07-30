<?php

namespace App\Http\Controllers\api;
use App\Models\User;       
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)){
            return response()->json([
                'status' => 'error',
                'message' => 'email atau password salah'
            ], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status' => 'success',
            'message' => 'login berhasil',
            'token' => $token,
            'user' => $user
        ]);
    } 
    public function logout(Request $request){
        $request->user()->currentAccesToken()->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'logout berhasil'
        ]);
    }
    //
    public function me(Request $request){
        return response()->json([
            'status' => 'success',
            'data' => $request->user()
        ]);
    }
}
