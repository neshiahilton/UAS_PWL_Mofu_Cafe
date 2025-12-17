<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    /**
     * GET /api/transactions
     * Menampilkan list riwayat transaksi (Support Pagination & Filter Tanggal)
     */
    public function index(Request $request)
    {
        // 1. Siapkan Query dengan Eager Loading (biar hemat query database)
        $query = Transaction::with(['cashier', 'member']);

        // 2. Filter Berdasarkan Tanggal (Opsional)
        // Param: ?start_date=2025-12-01&end_date=2025-12-31
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00', 
                $request->end_date . ' 23:59:59'
            ]);
        }

        // 3. Filter Berdasarkan Invoice (Search)
        if ($request->has('invoice')) {
            $query->where('invoice_code', 'LIKE', '%' . $request->invoice . '%');
        }

        // 4. Ambil data (Paginate 10 per halaman)
        $transactions = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'List Data Transaksi',
            'data'    => $transactions
        ]);
    }

    /**
     * GET /api/transactions/{id}
     * Menampilkan detail lengkap satu struk beserta item menunya
     */
    public function show($id)
    {
        // Cari transaksi, sekaligus ambil detail menu-nya
        $transaction = Transaction::with(['details.menu', 'cashier', 'member'])->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail Transaksi',
            'data'    => $transaction
        ]);
    }

    /**
     * POST /api/transactions (Checkout)
     */
    public function store(Request $request)
    {
        // 1. Validasi Input JSON
        $validator = \Validator::make($request->all(), [
            'cart_data'      => 'required|array', 
            'cart_data.*.id' => 'required|exists:menu,id', 
            'cart_data.*.qty'=> 'required|integer|min:1',
            'total_amount'   => 'required|numeric|min:0',
            'member_id'      => 'nullable|exists:members,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            // 2. Panggil Logic 'Berat' yang ada di Model
            $transaction = Transaction::createTransaction($request);

            // 3. Return JSON Sukses
            return response()->json([
                'success' => true,
                'message' => 'Transaksi Berhasil',
                'invoice' => $transaction->invoice_code,
                'points_earned' => $transaction->points_earned,
                'data' => $transaction
            ], 201);

        } catch (\Exception $e) {
            Log::error('API Transaction Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * GET /api/menus (List Menu untuk Frontend Kasir)
     */
    public function menus() 
    {
        $menus = Menu::where('stock', '>', 0)->get();
        return response()->json(['success' => true, 'data' => $menus]);
    }
}