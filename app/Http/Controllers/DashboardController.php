<?php

namespace App\Http\Controllers;

// use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard dengan data ringkasan.
     */
    public function index(): View
    {
        // Gaya Instance: Buat objek untuk setiap model yang akan digunakan
        $transactionModel = new Transaction(); 
        $productModel = new Product();
        $supplierModel = new Supplier();

        // 1. Data untuk KPI Cards
        // Menggunakan 'total_price' sesuai database
        $pendapatanHariIni = $transactionModel->whereDate('created_at', today())->sum('total_price');
        $jumlahTransaksiHariIni = $transactionModel->whereDate('created_at', today())->count();
        $totalProduk = $productModel->count();
        $totalSupplier = $supplierModel->count();

        // 2. Data untuk Grafik Penjualan 7 Hari Terakhir
        $salesData = $transactionModel->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_price) as total') 
            )
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // Proses data untuk Chart.js 
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('D, d M'); // Format: Thu, 16 Oct
            $chartData[$date] = 0;
        }
        foreach ($salesData as $data) {
            $chartData[$data->date] = $data->total;
        }
        $chartData = array_values($chartData);


        // 3. Data untuk Aktivitas Terbaru
        // Relasi 'details.product' tetap valid jika Model Transaction sudah diupdate relasinya
        $aktivitasTerbaru = $transactionModel->with('details.product')
            ->latest()
            ->take(5) // Ambil 5 transaksi terakhir
            ->get();

        // 4. Kirim semua data ke view 
        return view('dashboard', compact(
            'pendapatanHariIni',
            'jumlahTransaksiHariIni',
            'totalProduk',
            'totalSupplier',
            'chartLabels',
            'chartData',
            'aktivitasTerbaru'
        ));
    }
}