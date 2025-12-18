<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get current date ranges
        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');
        $monthStart = now()->startOfMonth()->format('Y-m-d');
        $monthEnd = now()->endOfMonth()->format('Y-m-d');
        $lastMonthStart = now()->subMonth()->startOfMonth()->format('Y-m-d');
        $lastMonthEnd = now()->subMonth()->endOfMonth()->format('Y-m-d');
        
        // Calculate statistics
        $stats = [
            // Total counts
            'total_purchases' => Purchase::count(),
            'total_suppliers' => Supplier::where('status', 'Active')->count(),
            'total_products' => Product::count(),
            
            // Financial stats
            'total_amount' => Purchase::sum('total'),
            'total_paid' => Purchase::sum('paid'),
            'total_due' => Purchase::sum('due'),
            
            // Today's stats
            'today_purchases' => Purchase::whereDate('date', $today)->count(),
            'today_amount' => Purchase::whereDate('date', $today)->sum('total'),
            
            // Yesterday's stats
            'yesterday_purchases' => Purchase::whereDate('date', $yesterday)->count(),
            'yesterday_amount' => Purchase::whereDate('date', $yesterday)->sum('total'),
            
            // This month's stats
            'month_purchases' => Purchase::whereBetween('date', [$monthStart, $monthEnd])->count(),
            'month_amount' => Purchase::whereBetween('date', [$monthStart, $monthEnd])->sum('total'),
            
            // Last month's stats
            'last_month_purchases' => Purchase::whereBetween('date', [$lastMonthStart, $lastMonthEnd])->count(),
            'last_month_amount' => Purchase::whereBetween('date', [$lastMonthStart, $lastMonthEnd])->sum('total'),
            
            // Status-based stats
            'pending_purchases' => Purchase::where('status', 'Pending')->count(),
            'completed_purchases' => Purchase::where('status', 'Completed')->count(),
            'cancelled_purchases' => Purchase::where('status', 'Cancelled')->count(),
            
            // Supplier stats
            'active_suppliers' => Supplier::where('status', 'Active')->count(),
            'inactive_suppliers' => Supplier::where('status', 'Inactive')->count(),
            
            // Product stats
            'in_stock_products' => Product::where('stock', '>', 0)->count(),
            'out_of_stock_products' => Product::where('stock', 0)->count(),
            'low_stock_products' => Product::where('stock', '<', 10)->where('stock', '>', 0)->count(),
        ];
        
        // Recent purchases (last 10)
        $recentPurchases = Purchase::with('supplier')
            ->latest()
            ->limit(10)
            ->get();
        
        // Top suppliers by purchase amount
        $topSuppliers = Supplier::withCount('purchases')
            ->withSum('purchases', 'total')
            ->having('purchases_count', '>', 0)
            ->orderBy('purchases_sum_total', 'desc')
            ->limit(5)
            ->get();
        
        // Top products by quantity purchased
        $topProducts = DB::table('purchase_items')
            ->join('products', 'purchase_items.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.name',
                'products.brand',
                'products.category',
                DB::raw('SUM(purchase_items.quantity) as total_quantity'),
                DB::raw('SUM(purchase_items.total_price) as total_amount')
            )
            ->groupBy('products.id', 'products.name', 'products.brand', 'products.category')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get();
        
        // Monthly purchase chart data
        $monthlyData = Purchase::select(
                DB::raw('MONTH(date) as month'),
                DB::raw('YEAR(date) as year'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total) as total_amount')
            )
            ->whereYear('date', date('Y'))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();
        
        // Format for chart
        $months = [];
        $counts = [];
        $amounts = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('F', mktime(0, 0, 0, $i, 1));
            $monthData = $monthlyData->where('month', $i)->first();
            $counts[] = $monthData ? $monthData->count : 0;
            $amounts[] = $monthData ? (float) $monthData->total_amount : 0;
        }
        
        // Supplier chart data
        $supplierData = Supplier::select(
                'status',
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('status')
            ->get();
        
        return view('dashboard.index', compact(
            'stats',
            'recentPurchases',
            'topSuppliers',
            'topProducts',
            'months',
            'counts',
            'amounts',
            'supplierData'
        ));
    }
    
    // Get chart data via AJAX
    public function getChartData(Request $request)
    {
        $year = $request->input('year', date('Y'));
        
        $monthlyData = Purchase::select(
                DB::raw('MONTH(date) as month'),
                DB::raw('YEAR(date) as year'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total) as total_amount')
            )
            ->whereYear('date', $year)
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();
        
        // Format for chart
        $months = [];
        $counts = [];
        $amounts = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('F', mktime(0, 0, 0, $i, 1));
            $monthData = $monthlyData->where('month', $i)->first();
            $counts[] = $monthData ? $monthData->count : 0;
            $amounts[] = $monthData ? (float) $monthData->total_amount : 0;
        }
        
        return response()->json([
            'months' => $months,
            'counts' => $counts,
            'amounts' => $amounts,
        ]);
    }
}