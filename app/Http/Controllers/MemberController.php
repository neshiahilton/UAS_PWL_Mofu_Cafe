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

        // Fitur Pencarian (Nama atau No HP)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('phone', 'LIKE', '%' . $search . '%');
            });
        }

        // Ambil data terbaru, 10 per halaman
        $members = $query->latest()->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    /**
     * Simpan Member Baru
     */
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|numeric|unique:members,phone',
            'email' => 'required|email|unique:members,email', 
        ], [
            'phone.unique' => 'Nomor HP ini sudah terdaftar!',
            'email.unique' => 'Email ini sudah terdaftar!',
            'phone.numeric' => 'Nomor HP harus berupa angka!'
        ]);

        // Simpan ke Database (Poin default 0 dari database)
        Member::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Member berhasil didaftarkan!');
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
}