<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Responses\ApiResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role ?? 'user',
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return ApiResponse::success([
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ], 'Kayıt başarılı', 201);

        } catch (\Exception $e) {
            return ApiResponse::error('Kayıt sırasında hata oluştu: ' . $e->getMessage(), 500);
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            if (!Auth::attempt($request->only('email', 'password'))) {
                return ApiResponse::error('E-posta veya şifre hatalı', 401);
            }

            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return ApiResponse::success([
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ], 'Giriş başarılı');

        } catch (\Exception $e) {
            return ApiResponse::error('Giriş sırasında hata oluştu: ' . $e->getMessage(), 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return ApiResponse::success(null, 'Çıkış başarılı');
        } catch (\Exception $e) {
            return ApiResponse::error('Çıkış sırasında hata oluştu: ' . $e->getMessage(), 500);
        }
    }

    public function user(Request $request)
    {
        try {
            return ApiResponse::success($request->user(), 'Kullanıcı bilgileri');
        } catch (\Exception $e) {
            return ApiResponse::error('Kullanıcı bilgileri alınamadı: ' . $e->getMessage(), 500);
        }
    }
}
