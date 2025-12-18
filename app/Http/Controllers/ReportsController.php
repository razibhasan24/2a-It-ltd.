<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportsController extends Controller
{
    // Show purchase reports page
    public function purchases()
    {
        $suppliers = Supplier::where('status', 'Active')->get();
        return view('reports.purchases', compact('suppliers'));
    }
    
    // Generate purchase report data
    public function generatePurchaseReport(Request $request)
    {
        $query = Purchase::with('supplier');
        
        // Apply filters
        $reportType = $request->get('report_type', 'monthly');
        $supplierId = $request->get('supplier_id');
        $status = $request->get('status');
        
        // Date filtering based on report type
        switch ($reportType) {
            case 'daily':
                $query->whereDate('date', Carbon::today());
                break;
                
            case 'weekly':
                $query->whereBetween('date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;
                
            case 'monthly':
                $month = $request->get('month', date('n'));
                $year = $request->get('year', date('Y'));
                $query->whereMonth('date', $month)
                      ->whereYear('date', $year);
                break;
                
            case 'yearly':
                $year = $request->get('year', date('Y'));
                $query->whereYear('date', $year);
                break;
                
            case 'custom':
                $startDate = $request->get('start_date');
                $endDate = $request->get('end_date');
                if ($startDate && $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                }
                break;
        }
        
        // Supplier filter
        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }
        
        // Status filter
        if ($status) {
            $query->where('status', $status);
        }
        
        // Get data
        $purchases = $query->orderBy('date', 'desc')->get();
        
        // Calculate summary
        $summary = [
            'total_orders' => $purchases->count(),
            'total_amount' => $purchases->sum('total'),
            'total_paid' => $purchases->sum('paid'),
            'total_due' => $purchases->sum('due'),
        ];
        
        // Prepare chart data
        $chartData = $this->prepareChartData($purchases, $reportType);
        
        // Format data for response
        $formattedData = $purchases->map(function ($purchase) {
            return [
                'id' => $purchase->id,
                'order_no' => $purchase->order_no,
                'date' => $purchase->date,
                'supplier_name' => $purchase->supplier->name,
                'total' => $purchase->total,
                'paid' => $purchase->paid,
                'due' => $purchase->due,
                'status' => $purchase->status,
            ];
        });
        
        return response()->json([
            'summary' => $summary,
            'data' => $formattedData,
            'charts' => $chartData,
        ]);
    }
    
    // Prepare chart data
    private function prepareChartData($purchases, $reportType)
    {
        // Trend chart data
        $trendData = $this->prepareTrendData($purchases, $reportType);
        
        // Status distribution
        $statusData = $this->prepareStatusData($purchases);
        
        return [
            'trend' => $trendData,
            'status' => $statusData,
        ];
    }
    
    // Prepare trend data for chart
    private function prepareTrendData($purchases, $reportType)
    {
        $labels = [];
        $data = [];
        
        if ($reportType === 'daily') {
            // Hourly data for daily report
            for ($hour = 0; $hour < 24; $hour++) {
                $labels[] = sprintf('%02d:00', $hour);
                $hourPurchases = $purchases->filter(function ($purchase) use ($hour) {
                    return Carbon::parse($purchase->date)->hour == $hour;
                });
                $data[] = $hourPurchases->sum('total');
            }
        } elseif ($reportType === 'weekly') {
            // Daily data for weekly report
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            foreach ($days as $day) {
                $labels[] = $day;
                $dayPurchases = $purchases->filter(function ($purchase) use ($day) {
                    return Carbon::parse($purchase->date)->englishDayOfWeek === $day;
                });
                $data[] = $dayPurchases->sum('total');
            }
        } elseif ($reportType === 'monthly') {
            // Daily data for monthly report (last 30 days)
            for ($i = 30; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $labels[] = $date->format('M d');
                $datePurchases = $purchases->filter(function ($purchase) use ($date) {
                    return Carbon::parse($purchase->date)->format('Y-m-d') === $date->format('Y-m-d');
                });
                $data[] = $datePurchases->sum('total');
            }
        } else {
            // Monthly data for yearly report
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            foreach ($months as $index => $month) {
                $labels[] = $month;
                $monthPurchases = $purchases->filter(function ($purchase) use ($index) {
                    return Carbon::parse($purchase->date)->month === ($index + 1);
                });
                $data[] = $monthPurchases->sum('total');
            }
        }
        
        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
    
    // Prepare status distribution data
    private function prepareStatusData($purchases)
    {
        $statuses = ['Pending', 'Completed', 'Cancelled'];
        $labels = [];
        $data = [];
        
        foreach ($statuses as $status) {
            $labels[] = $status;
            $count = $purchases->where('status', $status)->count();
            $data[] = $count;
        }
        
        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
    
    // Export report
    public function exportReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $query = Purchase::with('supplier');
        
        // Apply same filters as generateReport
        $reportType = $request->get('report_type', 'monthly');
        $supplierId = $request->get('supplier_id');
        $status = $request->get('status');
        
        // Date filtering
        switch ($reportType) {
            case 'daily':
                $query->whereDate('date', Carbon::today());
                break;
                
            case 'weekly':
                $query->whereBetween('date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;
                
            case 'monthly':
                $month = $request->get('month', date('n'));
                $year = $request->get('year', date('Y'));
                $query->whereMonth('date', $month)
                      ->whereYear('date', $year);
                break;
                
            case 'yearly':
                $year = $request->get('year', date('Y'));
                $query->whereYear('date', $year);
                break;
                
            case 'custom':
                $startDate = $request->get('start_date');
                $endDate = $request->get('end_date');
                if ($startDate && $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                }
                break;
        }
        
        // Supplier filter
        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }
        
        // Status filter
        if ($status) {
            $query->where('status', $status);
        }
        
        $purchases = $query->orderBy('date', 'desc')->get();
        
        // Prepare data for export
        $data = [
            'purchases' => $purchases,
            'summary' => [
                'total_orders' => $purchases->count(),
                'total_amount' => $purchases->sum('total'),
                'total_paid' => $purchases->sum('paid'),
                'total_due' => $purchases->sum('due'),
            ],
            'filters' => $request->all(),
        ];
        
        // Return based on format
        if ($format === 'pdf') {
            return $this->exportPdf($data);
        } elseif ($format === 'excel') {
            return $this->exportExcel($data);
        } else {
            return $this->exportCsv($data);
        }
    }
    
    // Export as PDF
    private function exportPdf($data)
    {
        // You can use Laravel DomPDF or any other PDF library
        // For now, return a simple view
        return view('reports.export.pdf', $data);
    }
    
    // Export as Excel
    private function exportExcel($data)
    {
        // For simplicity, return a CSV for now
        // You can use Maatwebsite\Excel package for better Excel export
        return $this->exportCsv($data);
    }
    
    // Export as CSV
    private function exportCsv($data)
    {
        $fileName = 'purchase_report_' . date('Y-m-d') . '.csv';
        
        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        );
        
        $callback = function() use($data) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Order No', 'Date', 'Supplier', 'Total', 'Paid', 'Due', 'Status']);
            
            // Data rows
            foreach ($data['purchases'] as $purchase) {
                fputcsv($file, [
                    $purchase->order_no,
                    $purchase->date,
                    $purchase->supplier->name,
                    $purchase->total,
                    $purchase->paid,
                    $purchase->due,
                    $purchase->status,
                ]);
            }
            
            // Summary row
            fputcsv($file, []);
            fputcsv($file, ['SUMMARY', '', '', '', '', '']);
            fputcsv($file, ['Total Orders', $data['summary']['total_orders']]);
            fputcsv($file, ['Total Amount', $data['summary']['total_amount']]);
            fputcsv($file, ['Total Paid', $data['summary']['total_paid']]);
            fputcsv($file, ['Total Due', $data['summary']['total_due']]);
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    // Supplier reports view
    public function suppliers()
    {
        return view('reports.suppliers');
    }
    
    // Product reports view
    public function products()
    {
        return view('reports.products');
    }
}