<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'invoice_code',
        'user_id',
        'member_id',
        'total_amount',
        'points_used',
        'points_earned',
        'payment_method',
    ];

    /**
     * Relasi ke User (Kasir)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Detail Transaksi
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class, 'transaction_id');
    }

    /**
     * Relasi ke Member
     */
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    /**
     * Method Utama: Membuat Transaksi Lengkap (Header, Detail, Stok, Poin)
     * Mengambil alih logika dari Controller.
     */
    public static function createTransaction(Request $request): self
    {
        return DB::transaction(function () use ($request) {
            
            // --- LOGIKA BARU (SUPPORT WEB & API) ---
            // Ambil inputnya dulu
            $inputCart = $request->input('cart_data'); // Bisa dari name="cart_data"

            // Cek tipe datanya
            if (is_string($inputCart)) {
                // Kalau string (dari Web Form), kita decode
                $cartItems = json_decode($inputCart, true);
            } elseif (is_array($inputCart)) {
                // Kalau array (dari API JSON), langsung pakai
                $cartItems = $inputCart;
            } else {
                // Kalau kosong/format salah
                $cartItems = null; 
            }

            if (!$cartItems) {
                throw new \Exception("Data keranjang kosong atau format salah.");
            }

            // 2. Generate Invoice Code (INV-YYYYMMDD-XXXX)
            $today = date('Ymd');
            $lastTrans = self::whereDate('created_at', date('Y-m-d'))->latest()->first();
            $sequence = $lastTrans ? (intval(substr($lastTrans->invoice_code, -4)) + 1) : 1;
            $invoiceCode = 'INV-' . $today . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            // 3. Buat Header Transaksi
            $transaction = new self();
            $transaction->invoice_code = $invoiceCode;
            $transaction->user_id = Auth::id(); // Kasir yang login
            $transaction->member_id = $request->member_id; // Bisa null
            $transaction->total_amount = $request->total_amount;
            $transaction->payment_method = 'cash'; // Default
            $transaction->points_earned = 0;
            $transaction->points_used = 0;
            $transaction->save();

            // 4. Loop Detail Items & Kurangi Stok
            foreach ($cartItems as $item) {
                // Simpan Detail
                $transaction->details()->create([
                    'menu_id'        => $item['id'],
                    'quantity'       => $item['qty'],
                    'price_snapshot' => $item['price'],
                    'subtotal'       => $item['price'] * $item['qty'],
                ]);

                // Kurangi Stok Menu
                $menu = Menu::find($item['id']);
                if ($menu) {
                    $menu->decrement('stock', $item['qty']);
                }
            }

            // 5. Logic Member & Poin Otomatis
            if ($request->member_id) {
                $member = Member::find($request->member_id);
                if ($member) {
                    // Setiap kali transaksi berhasil, member dapat tepat 1 Poin.
                    $pointsEarned = 1;
                    
                    // Tambah ke Member
                    $member->increment('points', $pointsEarned);

                    // Update Transaksi
                    $transaction->points_earned = $pointsEarned;
                    $transaction->save();
                }
            }

            return $transaction;
        });
    }
}