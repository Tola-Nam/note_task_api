<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'phonenumber' => 'required|unique:users',
            'password' => 'required|min:6',
            'gender' => 'nullable|in:male,female,other'
        ]);

        $user = User::create([
            'phonenumber' => $request->phonenumber,
            'password' => Hash::make($request->password),
            'gender' => $request->gender,
        ]);

        $token = JWTAuth::fromUser($user);

        // Return token and full user data
        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'phonenumber' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('phonenumber', $request->phonenumber)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = JWTAuth::fromUser($user);

        // Return token and full user data
        // return response()->json([
        //     'token' => $token,
        //     'user' => $user
        // ]);
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);

    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }
}
