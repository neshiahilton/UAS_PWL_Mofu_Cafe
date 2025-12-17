<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Menu;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $menus = Menu::where('status', 'active')->with('promo')->get();

        // 1. Eager Loading untuk efisiensi (Kasir & Member)
        $query = Transaction::with(['user', 'member']);

        // 2. Logika Search & Filter (Sesuai Gambar)
        if ($request->has('search') && $request->search != null) {
            $query->where('invoice_code', 'LIKE', '%' . $request->search . '%');
        }
        if ($request->has('date') && $request->date != null) {
            $query->whereDate('created_at', $request->date);
        }

        // 3. Ambil data dengan Pagination
        $transactions = $query->latest()->paginate(10)->appends($request->all());

        // 4. Hitung Statistik untuk KPI Cards di bagian atas gambar
        $totalPenjualan = Transaction::whereDate('created_at', now()->toDateString())->sum('total_amount');
        $transaksiSukses = Transaction::whereDate('created_at', now()->toDateString())->count();
        $rataRata = $transaksiSukses > 0 ? $totalPenjualan / $transaksiSukses : 0;

        return view('transactions.index', compact(
            'transactions', 
            'totalPenjualan', 
            'transaksiSukses', 
            'rataRata',
            'menus'
        ));
    }

    /**
     * Proses Simpan Transaksi (API & Web)
     */
    public function store(Request $request) 
    {
        // Validasi Data sesuai kolom database
        $request->validate([
            'user_id'        => 'required',
            'total_amount'   => 'required|numeric',
            'payment_method' => 'required|string',
            'items'          => 'required|array'
        ]);

        try {
            return DB::transaction(function () use ($request) {
                // 1. Simpan Header Transaksi
                $transaction = Transaction::create([
                    'invoice_code'   => 'INV-' . strtoupper(uniqid()), // Sesuai kolom database
                    'user_id'        => $request->user_id,
                    'member_id'      => $request->member_id ?? null,
                    'total_amount'   => $request->total_amount, // Sesuai kolom database
                    'payment_method' => $request->payment_method,
                    'points_earned'  => 1,
                    'points_used'    => $request->points_used ?? 0,
                ]);

                // 2. LOGIKA UPDATE POIN MEMBER
                if ($request->member_id) {
                    $member = Member::find($request->member_id);
                    if ($member) {
                        // Kurangi poin yang digunakan
                        if ($request->points_used > 0) {
                            $member->decrement('points', $request->points_used);
                        }
                        // Tambahkan poin baru dari transaksi ini
                        $member->increment('points', $transaction->points_earned);
                    }
                }
                
                // 3. Simpan Detail Item
                foreach ($request->items as $item) {
                    // Hitung subtotal bersih per item (setelah diskon)
                    $price = floatval($item['price']);
                    $qty = intval($item['qty']);
                    $promo = floatval($item['promo'] ?? 0);
                    $subtotal = ($price * $qty) - ($price * ($promo / 100) * $qty);

                    TransactionDetail::create([
                        'transaction_id' => $transaction->id, // Foreign key ke tabel transaksi
                        'menu_id'        => $item['id'],
                        'quantity'       => $qty, // Sesuai kolom quantity
                        'price_snapshot' => $price, // Harga asli sebelum diskon
                        'subtotal'       => $subtotal // Total harga item ini
                    ]);

                    // 4. Update Stok Menu
                    $menu = Menu::find($item['id']);
                    if ($menu) {
                        $menu->decrement('stock', $qty);
                    }
                }

                if ($transaction->member_id) {
                    try {
                        $this->sendMemberEmail($transaction->id);
                    } catch (\Exception $e) {
                        // Log error email tapi transaksi tetap jalan terus
                        Log::error("Email gagal dikirim: " . $e->getMessage());
                    }
                }

                if ($request->wantsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => true, 
                        'message' => 'Transaksi berhasil disimpan',
                        'invoice' => $transaction->invoice_code
                    ], 201);
                }

                return redirect()->route('transactions.history')->with('success', 'Transaksi Berhasil');
            });

        } catch (\Exception $e) {
            Log::error("Gagal Simpan Transaksi: " . $e->getMessage());
            
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan sistem'], 500);
            }
            return back()->with('error', 'Gagal memproses transaksi');
        }
    }

    /**
     * Detail Transaksi
     */
    public function show($id)
    {
        // Ambil data transaksi beserta relasi detail, menu, kasir(user), dan member [cite: 101, 103]
        $transaction = Transaction::with(['details.menu', 'user', 'member'])->find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        // Mengirim data dalam format JSON untuk kebutuhan Modal [cite: 114, 125]
        return response()->json([
            'transaction' => $transaction,
            'formatted_date' => $transaction->created_at->format('d M Y, H:i A')
        ]);
    }

    /**
     * Method Private untuk Handle Pengiriman Email Member
     */
    private function sendMemberEmail($transactionId)
    {
        // Load detail, menu, dan member sekaligus
        $transaction = Transaction::with(['details.menu', 'member'])->find($transactionId);

        if (!$transaction->member || !$transaction->member->email) {
            return; 
        }

        $to = $transaction->member->email;
        
        // Pastikan variabel di sini sama dengan yang ada di file .blade.php kamu
        $data = [
            'invoice'        => $transaction->invoice_code,
            'member'         => $transaction->member->name,
            'details'        => $transaction->details,
            'total'          => $transaction->total_amount,
            'payment'        => $transaction->payment_method,
            'date'           => $transaction->created_at->format('d M Y H:i'),
            // TAMBAHKAN DUA BARIS INI:
            'points_used'    => $transaction->points_used,
            'current_points' => $transaction->member->points
        ];

        Mail::send('transactions.transmail', $data, function ($message) use ($to, $transaction) {
            $message->to($to)
                    ->subject("Nota Digital Mofu Cafe - " . $transaction->invoice_code);
        });
    }

    
}