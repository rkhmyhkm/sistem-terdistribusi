<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message' => 'Register berhasil'
        ]);
    }

   public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Login gagal'], 401);
        }

        // ROLE BERDASARKAN EMAIL
        if ($user->email == 'admin@mail.com') {
            $role = ['product-store'];
        } else {
            $role = ['product-list'];
        }

        $token = $user->createToken('api-token', $role)->plainTextToken;

        return response()->json([
            'token' => $token,
            'role' => $role
        ]);
    }
}