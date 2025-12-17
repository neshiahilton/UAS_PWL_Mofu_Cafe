<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Menu;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    /**
     * Tampilkan Halaman Kasir (POS)
     */
    public function index(): View
    {
        // Ambil data untuk dropdown/pilihan di kasir
        $menus = Menu::all();
        $members = Member::all();

        return view('transactions.index', compact('menus', 'members'));
    }

    /**
     * Tampilkan Riwayat Transaksi (Admin)
     */
    public function history(): View
    {
        $transactions = Transaction::latest()->paginate(10);
        return view('transactions.history', compact('transactions'));
    }

    /**
     * Proses Simpan Transaksi
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi Input Dasar
        $request->validate([
            'cart_data'    => 'required', // JSON string dari frontend
            'total_amount' => 'required|numeric|min:0',
            'member_id'    => 'nullable|exists:members,id',
        ]);

        try {
            // Panggil Method Static di Model (Logic Berat ada di sana)
            $transaction = Transaction::createTransaction($request);

            // Redirect Sukses
            return redirect()->route('transactions.index')
                ->with('success', 'Transaksi Berhasil! Invoice: ' . $transaction->invoice_code);

        } catch (\Exception $e) {
            // Log error untuk developer
            Log::error('Transaksi Gagal: ' . $e->getMessage());

            // Redirect Error ke user
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Detail Transaksi
     */
    public function show($id): View
    {
        $transaction = Transaction::with(['details.menu', 'member', 'cashier'])->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }
}