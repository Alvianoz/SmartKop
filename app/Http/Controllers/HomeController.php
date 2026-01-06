<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        // Data untuk KPI Cards
        $penjualanHariIni = Transaction::whereDate('created_at', today())->sum('total_amount') ?? 0;
        $stokHabis = Product::where('stock', 0)->count();
        $stokTersedia = Product::where('stock', '>', 0)->count();

        // 1. Data untuk grafik penjualan harian (7 hari terakhir)
        $dailyLabels = [];
        $dailyData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyLabels[] = $date->format('d M');
            
            $sales = Transaction::whereDate('created_at', $date->format('Y-m-d'))
                ->sum('total_amount') ?? 0;
            $dailyData[] = (float) $sales;
        }

        // 2. Data untuk grafik penjualan bulanan (12 bulan terakhir)
        $monthlyLabels = [];
        $monthlyData = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');
            
            $sales = Transaction::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount') ?? 0;
            $monthlyData[] = (float) $sales;
        }

        // 3. Data untuk pie chart metode pembayaran
        $paymentMethodStats = Transaction::select('payment_method')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('payment_method')
            ->get();

        $paymentMethodLabels = [];
        $paymentMethodData = [];

        // Mapping untuk label yang lebih friendly
        $methodMapping = [
            'cash' => 'Cash',
            'qris' => 'QRIS',
            'debit' => 'Debit Card'
        ];

        foreach ($paymentMethodStats as $method) {
            $paymentMethodLabels[] = $methodMapping[$method->payment_method] ?? ucfirst($method->payment_method);
            $paymentMethodData[] = $method->total;
        }

        // Jika tidak ada data metode pembayaran, beri default
        if (empty($paymentMethodLabels)) {
            $paymentMethodLabels = ['Cash', 'QRIS', 'Debit Card'];
            $paymentMethodData = [0, 0, 0];
        }

        // 4. Data untuk top products (5 produk terlaris)
        $topProductsStats = DB::table('product_transaction')
            ->join('products', 'product_transaction.product_id', '=', 'products.id')
            ->select('products.name')
            ->selectRaw('SUM(product_transaction.quantity) as total_sold')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $topProductLabels = [];
        $topProductData = [];

        foreach ($topProductsStats as $product) {
            // Potong nama produk jika terlalu panjang
            $productName = strlen($product->name) > 20 
                ? substr($product->name, 0, 20) . '...' 
                : $product->name;
            
            $topProductLabels[] = $productName;
            $topProductData[] = $product->total_sold;
        }

        // Jika tidak ada data produk, beri default
        if (empty($topProductLabels)) {
            $topProductLabels = ['Belum ada data', '', '', '', ''];
            $topProductData = [0, 0, 0, 0, 0];
        }

        // Untuk backward compatibility dengan view lama (jika masih ada)
        $labels = $dailyLabels;
        $data = $dailyData;

        return view('home', compact(
            // KPI Data
            'penjualanHariIni',
            'stokHabis', 
            'stokTersedia',
            
            // Grafik Harian
            'dailyLabels',
            'dailyData',
            
            // Grafik Bulanan
            'monthlyLabels',
            'monthlyData',
            
            // Pie Chart Metode Pembayaran
            'paymentMethodLabels',
            'paymentMethodData',
            
            // Bar Chart Top Products
            'topProductLabels',
            'topProductData',
            
            // Backward compatibility
            'labels',
            'data'
        ));
    }

    /**
     * Get sales data for specific date range
     * Helper method untuk keperluan lain jika diperlukan
     */
    public function getSalesDataByDateRange($startDate, $endDate)
    {
        return Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
    }

    /**
     * Get monthly sales summary
     * Helper method untuk report bulanan
     */
    public function getMonthlySalesSummary($year = null)
    {
        $year = $year ?? Carbon::now()->year;
        
        return Transaction::whereYear('created_at', $year)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as total_sales'),
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('AVG(total_amount) as avg_transaction')
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();
    }

    /**
     * Get product performance data
     * Helper method untuk analisis produk
     */
    public function getProductPerformance()
    {
        return DB::table('product_transaction')
            ->join('products', 'product_transaction.product_id', '=', 'products.id')
            ->join('transactions', 'product_transaction.transaction_id', '=', 'transactions.id')
            ->select(
                'products.id',
                'products.name',
                'products.category',
                DB::raw('SUM(product_transaction.quantity) as total_sold'),
                DB::raw('SUM(product_transaction.quantity * product_transaction.price_per_item) as total_revenue'),
                DB::raw('COUNT(DISTINCT product_transaction.transaction_id) as transaction_count')
            )
            ->groupBy('products.id', 'products.name', 'products.category')
            ->orderByDesc('total_revenue')
            ->get();
    }
}