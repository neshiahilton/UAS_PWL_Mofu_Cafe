<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // GET /api/members (Bisa search)
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%$search%")
                  ->orWhere('phone', 'LIKE', "%$search%");
        }

        $members = $query->latest()->get(); // API biasanya get semua atau paginate

        return response()->json([
            'success' => true,
            'data' => $members
        ]);
    }

    // GET /api/members/{phone} (Cari spesifik buat kasir)
    public function show($phone)
    {
        $member = Member::where('phone', $phone)->first();

        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Member tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $member
        ]);
    }

    // POST /api/members (Daftar Member Baru)
    public function store(Request $request)
    {
        // Validasi Manual untuk API
        $validator = \Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'nullable|numeric|unique:members,phone',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $member = Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'points' => 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil didaftarkan',
            'data' => $member
        ], 201);
    }
}