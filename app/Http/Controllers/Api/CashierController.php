<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    // 1. Ambil Data Menu untuk ditampilkan di Kasir
    public function getMenus()
    {
        $menus = Menu::all();
        return response()->json([
            'status' => 'success',
            'data' => $menus
        ]);
    }

    // 2. Input Member Baru
    public function storeMember(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|numeric|unique:members,phone', // Asumsi table members
        ]);

        $member = Member::create([
            'name' => $request->name,
            'phone' => $request->phone,
            // default poin 0 atau level 'basic' bisa ditaruh di migration
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Member berhasil ditambahkan',
            'data' => $member
        ]);
    }

    // 3. Simpan Transaksi (Header + Detail)
    public function storeTransaction(Request $request)
    {
        // Validasi input dari Node.js
        $request->validate([
            'staff_name' => 'required',
            'items' => 'required|array', // Array berisi menu_id dan qty
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1',
            'member_id' => 'nullable|exists:members,id' // Bisa null kalau non-member
        ]);

        DB::beginTransaction(); // Mulai transaksi database
        try {
            // Hitung Total Harga di Backend (Lebih aman daripada terima total dari frontend)
            $totalPrice = 0;
            foreach($request->items as $item) {
                $menu = Menu::find($item['menu_id']);
                $totalPrice += $menu->price * $item['qty'];
            }

            // A. Simpan Header Transaksi
            $transaction = Transaction::create([
                'invoice_no' => 'INV-' . time(), // Contoh generate invoice
                'staff_name' => $request->staff_name,
                'member_id' => $request->member_id,
                'total_amount' => $totalPrice,
                'transaction_date' => now(),
            ]);

            // B. Simpan Detail Transaksi
            foreach($request->items as $item) {
                $menu = Menu::find($item['menu_id']);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'menu_id' => $item['menu_id'],
                    'qty' => $item['qty'],
                    'subtotal' => $menu->price * $item['qty']
                ]);
            }

            DB::commit(); // Simpan permanen jika tidak ada error

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil disimpan',
                'invoice' => $transaction->invoice_no
            ]);

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua jika ada error
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}