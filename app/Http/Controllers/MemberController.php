<?php

namespace App\Http\Controllers;

use App\Models\Member; 
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Menampilkan daftar member
     */
    public function index(Request $request)
    {
        $query = Member::query();
        $members = $query->latest()->paginate(10);

        // Fitur Pencarian (Nama atau No HP)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('phone', 'LIKE', '%' . $search . '%');
            });
        }

        // Ambil data terbaru
        $members = $query->latest()->paginate(10)->withQueryString();

        // Data Statistik
        $totalMembers = Member::count();
        $newMembersThisMonth = Member::whereMonth('created_at', now()->month)
                                     ->whereYear('created_at', now()->year)
                                     ->count();
        $topSpender = Member::orderBy('points', 'desc')->first();

        // CEK DISINI: Jika permintaan meminta JSON (dari Node.js), kirim JSON
        if ($request->wantsJson()) {
                return response()->json($members); // Laravel otomatis menyertakan array 'data'
            }

        // Jika dibuka biasa di Laravel
        return view('members.index', compact('members', 'totalMembers', 'newMembersThisMonth', 'topSpender'));
    }


    /**
     * Simpan Member Baru
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15|unique:members,phone', // No HP tidak boleh kembar
            'email' => 'nullable|email',
        ]);

        // 2. Simpan ke Database
        $member = Member::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'points' => 0 // Member baru mulai dari 0 poin
        ]);

        // 3. Kembalikan JSON Sukses
        return response()->json([
            'success' => true,
            'message' => 'Member berhasil ditambahkan!',
            'data' => $member
        ], 201);
    }
    
    /**
     * Update Member
     */
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:members,email,'.$id,
            'phone'  => 'required|numeric|unique:members,phone,'.$id,
        ]);

        $member->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Data member berhasil diperbarui!');
    }

    /**
     * Hapus Member
     */
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->back()->with('success', 'Member berhasil dihapus!');
    }

    public function search(Request $request) {
        $member = Member::where('phone', $request->phone)->first();
        
        if ($member) {
            return response()->json([
                'success' => true, 
                'data' => [
                    'id' => $member->id,
                    'name' => $member->name,
                    'points' => $member->points ?? 0
                ]
            ]);
        }
        return response()->json(['success' => false, 'message' => 'Member tidak ditemukan']);
    }
        
}