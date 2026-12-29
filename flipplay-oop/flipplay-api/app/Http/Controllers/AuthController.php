<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    // POST /api/auth/register  (public)
    public function register(RegisterRequest $request): JsonResponse
    {
        // Hanya name, email, password yang diambil. Field "role" dari request diabaikan,
        // sehingga akun baru selalu berperan "user" (default).
        // Password otomatis di-hash oleh cast 'hashed' di model User.
        $user = User::create($request->safe()->only(['name', 'email', 'password']));

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user'    => new UserResource($user),
        ], 201);
    }

    // POST /api/auth/login  (public)
    public function login(LoginRequest $request): JsonResponse
    {
        $token = auth('api')->attempt($request->only('email', 'password'));

        if (! $token) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        return response()->json([
            'message'    => 'Login berhasil',
            'user'       => new UserResource(auth('api')->user()),
            'token'      => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->getTTL() * 60, // detik
        ]);
    }

    // GET /api/auth/me  (protected)
    public function me(): JsonResponse
    {
        return response()->json([
            'user' => new UserResource(auth('api')->user()),
        ]);
    }

    // POST /api/auth/logout  (protected)
    public function logout(): JsonResponse
    {
        // Token dimasukkan ke blacklist, jadi tidak bisa dipakai lagi
        auth('api')->logout();

        return response()->json(['message' => 'Logout berhasil, token tidak dapat dipakai lagi']);
    }
}