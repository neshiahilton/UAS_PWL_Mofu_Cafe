<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Simpan ke database
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password), // Enkripsi password
            'role' => 'kasir',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil!',
            'user' => $user
        ], 201);
    }

    // POST /api/login
    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cek Credential (Email & Password cocok ga?)
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password salah!'
            ], 401);
        }

        // 3. Ambil Data User
        $user = User::where('email', $request->email)->firstOrFail();

        // 4. BUAT TOKEN SANCTUM (Ini kuncinya!)
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Kembalikan Token ke User
        return response()->json([
            'success' => true,
            'message' => 'Login Berhasil',
            'token'   => $token, // <-- Token ini nanti dipakai buat akses API lain
            'user'    => $user
        ]);
    }

    // POST /api/logout
    public function logout(Request $request)
    {
        // Hapus token yang sedang dipakai (biar ga bisa dipake lagi)
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout Berhasil'
        ]);
    }
}