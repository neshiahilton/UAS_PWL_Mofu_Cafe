<?php

namespace App\Http\Controllers;

// use App\Models\Product;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard dengan data ringkasan.
     */
    public function index()
{
    $today = now()->toDateString();

    // 1. Pendapatan Hari Ini (dari tabel transactions kolom total_amount)
    $pendapatanHariIni = \App\Models\Transaction::whereDate('created_at', $today)->sum('total_amount');

    // 2. Jumlah Transaksi Hari Ini
    $jumlahTransaksiHariIni = \App\Models\Transaction::whereDate('created_at', $today)->count();

    // 3. Total Produk (mengacu ke model Menu)
    $totalProduk = \App\Models\Menu::count();

    // 4. Total Promo Aktif (Tambahan biar Dashboard lebih informatif)
    $totalPromo = \App\Models\Promo::where('status', 'active')->count();

    // 5. Aktivitas Terbaru (ambil relasi details dan user sebagai kasir)
    $aktivitasTerbaru = \App\Models\Transaction::with(['details', 'user'])
                        ->latest()
                        ->take(5)
                        ->get();

    // 6. Data Chart (7 Hari Terakhir)
    $chartLabels = [];
    $chartData = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $chartLabels[] = $date->format('d M');
        $chartData[] = \App\Models\Transaction::whereDate('created_at', $date->toDateString())->sum('total_amount');
    }

    return view('dashboard', compact(
        'pendapatanHariIni', 
        'jumlahTransaksiHariIni', 
        'totalProduk', 
        'totalPromo', 
        'aktivitasTerbaru',
        'chartLabels',
        'chartData'
    ));
}
}