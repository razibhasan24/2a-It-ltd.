<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    // Display a listing of suppliers with search and pagination
    public function index(Request $request)
    {
        $query = Supplier::query();
        
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile_no', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }
        
        // Status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Order by
        $query->orderBy('id', 'desc');
        
        // Pagination
        $suppliers = $query->paginate($request->input('per_page', 10));
        
        // For AJAX requests, return JSON
        if ($request->ajax()) {
            return response()->json([
                'suppliers' => $suppliers,
                'html' => view('suppliers.partials.table', compact('suppliers'))->render()
            ]);
        }
        
        return view('suppliers.index', compact('suppliers'));
    }

    // Show the form for creating a new supplier
    public function create()
    {
        return view('suppliers.create');
    }

    // Store a newly created supplier
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile_no' => 'required|string|max:15',
            'email' => 'nullable|email|max:255|unique:suppliers,email',
            'address' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    // Display the specified supplier
    public function show($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.show', compact('supplier'));
    }

    // Show the form for editing the specified supplier
    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    // Update the specified supplier
    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile_no' => 'required|numeric|max:15',
            'email' => 'nullable|email|max:255|unique:suppliers,email,' . $supplier->id,
            'address' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    // Remove the specified supplier
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        
        // Check if supplier has purchases
        if ($supplier->purchases()->exists()) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Cannot delete supplier because they have purchase records.');
        }
        
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }

    // Export to CSV
    public function exportCsv()
    {
        $fileName = 'suppliers_' . date('Y-m-d') . '.csv';
        $suppliers = Supplier::all();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = ['S/L', 'Name', 'Mobile No.', 'Email', 'Address', 'Status', 'Created At'];

        $callback = function() use($suppliers, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($suppliers as $key => $supplier) {
                $row = [
                    $key + 1,
                    $supplier->name,
                    $supplier->mobile_no,
                    $supplier->email,
                    $supplier->address,
                    $supplier->status,
                    $supplier->created_at->format('Y-m-d H:i:s')
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Export to Excel (requires maatwebsite/excel package)
    public function exportExcel()
    {
        return Excel::download(new SuppliersExport, 'suppliers.xlsx');
    }

    // Get suppliers for dropdown/select2
    public function getSuppliers(Request $request)
    {
        $search = $request->get('q');
        
        $suppliers = Supplier::where('status', 'Active')
            ->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('mobile_no', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();

        return response()->json($suppliers);
    }
}