<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Display a listing of products with search and pagination
    public function index(Request $request)
    {
        $query = Product::query();
        
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Category filter
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }
        
        // Brand filter
        if ($request->has('brand') && !empty($request->brand)) {
            $query->where('brand', $request->brand);
        }
        
        // Price range filter
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Order by
        $query->orderBy('id', 'desc');
        
        // Pagination
        $products = $query->paginate($request->input('per_page', 10));
        
        // Get unique categories and brands for filters
        $categories = Product::distinct()->pluck('category');
        $brands = Product::distinct()->pluck('brand');
        
        if ($request->ajax()) {
            return response()->json([
                'products' => $products,
                'html' => view('products.partials.table', compact('products'))->render()
            ]);
        }
        
        return view('products.index', compact('products', 'categories', 'brands'));
    }

    // Show the form for creating a new product
    public function create()
    {
        return view('products.create');
    }

    // Store a newly created product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    // Display the specified product
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    // Show the form for editing the specified product
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Update the specified product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    // Remove the specified product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Check if product is used in purchase items
        // if ($product->purchaseItems()->exists()) {
        //     return redirect()->route('products.index')
        //         ->with('error', 'Cannot delete product because it is used in purchase orders.');
        // }
        
        // Delete image if exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    // Get products for dropdown/select2
    public function getProducts(Request $request)
    {
        $search = $request->get('q');
        
        $products = Product::where('stock', '>', 0)
            ->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('brand', 'like', "%{$search}%");
            })
            ->select('id', 'name', 'brand', 'category', 'price')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    // Update stock
    public function updateStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'stock' => 'required|integer|min:0',
            'type' => 'required|in:add,subtract',
        ]);

        if ($request->type == 'add') {
            $product->increment('stock', $request->stock);
        } else {
            if ($product->stock < $request->stock) {
                return back()->with('error', 'Insufficient stock.');
            }
            $product->decrement('stock', $request->stock);
        }

        return back()->with('success', 'Stock updated successfully.');
    }

    // Export to CSV
    public function exportCsv()
    {
        $fileName = 'products_' . date('Y-m-d') . '.csv';
        $products = Product::all();

        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        );

        $columns = ['ID', 'Name', 'Brand', 'Category', 'Description', 'Price', 'Stock', 'Unit', 'Created At'];

        $callback = function() use($products, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($products as $product) {
                $row = [
                    $product->id,
                    $product->name,
                    $product->brand,
                    $product->category,
                    $product->description,
                    $product->price,
                    $product->stock,
                    $product->unit,
                    $product->created_at->format('Y-m-d H:i:s')
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}