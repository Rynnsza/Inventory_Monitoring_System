<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Metrik Statistik Utama
        $totalProducts = Product::count();
        
        // Total Nilai Aset (Harga Beli * Jumlah Stok)
        $totalAssetValue = Product::sum(DB::raw('quantity * purchase_price'));
        
        // Produk Stok Rendah (di bawah batas minimum, tetapi di atas 0)
        $lowStockCount = Product::where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'min_quantity')
            ->count();
            
        // Produk Habis (Stok 0 atau kurang)
        $outOfStockCount = Product::where('quantity', '<=', 0)->count();
        
        // Total Supplier
        $totalSuppliers = Supplier::count();

        // 2. Aktivitas Terbaru (Log Mutasi Stok Terakhir)
        $recentMovements = StockMovement::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // 3. Distribusi Produk per Kategori (Untuk Chart.js)
        $categoriesData = Category::withCount('products')->get();
        $chartLabels = $categoriesData->pluck('name')->toArray();
        $chartValues = $categoriesData->pluck('products_count')->toArray();

        // 4. Data Tren Mutasi 7 Hari Terakhir (Untuk Chart.js)
        $movementStats = StockMovement::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw("SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END) as stock_in"),
                DB::raw("SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END) as stock_out")
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $trendLabels = [];
        $trendIn = [];
        $trendOut = [];

        // Inisialisasi data 7 hari terakhir agar grafik terisi penuh walaupun ada hari kosong
        for ($i = 6; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->format('Y-m-d');
            $dateLabel = now()->subDays($i)->format('d M');
            $trendLabels[] = $dateLabel;
            
            $found = $movementStats->firstWhere('date', $dateStr);
            $trendIn[] = $found ? (int)$found->stock_in : 0;
            $trendOut[] = $found ? (int)$found->stock_out : 0;
        }

        return view('dashboard', compact(
            'totalProducts',
            'totalAssetValue',
            'lowStockCount',
            'outOfStockCount',
            'totalSuppliers',
            'recentMovements',
            'chartLabels',
            'chartValues',
            'trendLabels',
            'trendIn',
            'trendOut'
        ));
    }
}
