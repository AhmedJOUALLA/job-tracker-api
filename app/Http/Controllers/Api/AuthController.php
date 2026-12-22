<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|max:50|min:3",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:8|confirmed",
        ]);
        $user = User::create($data);
        $token = $user->createToken("auth_token")->plainTextToken;

        return response()->json(
            [
                "user" => $user,
                "token" => $token,
            ],
            201,
        );
    }
}
