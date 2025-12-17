<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mendapatkan semua user
        return User::all();
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Mendapatkan user berdasarkan ID
        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'User not found'], 404);
        return $user;
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Hash password
        $validatedData['password'] = bcrypt($validatedData['password']);

        // Buat user baru
        $user = User::create($validatedData);

        return response()->json($user, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Validasi input
        $validatedData = $request->validate([
            'name'     => 'nullable|string|max:255',
            'email'    => 'nullable|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
        ]);

        // Hash password jika ada input password baru
        if (isset($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        }

        // Update user
        $user->update($validatedData);

        return response()->json($user, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Menghapus user berdasarkan ID
        $user = User::find($id);

        if (!$user) return response()->json(['message' => 'User not found'], 404);

        $user->delete();
        return response()->json(null, 204);
    }


    /**
     * Method custom 'lihat' (sesuai slide).
     */
    public function view()
    {
        // Logika ini bebas, sebagai contoh kita ambil 5 user terbaru
        $users = \App\Models\User::orderBy('created_at', 'desc')
                                 ->take(5)
                                 ->get();

        return response()->json([
            'message' => 'Ini adalah method custom view()',
            'data_contoh' => $users
        ]);
    }
}