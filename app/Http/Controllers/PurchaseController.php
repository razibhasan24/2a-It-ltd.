<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // ✅ LIST
   public function index()
{
    $purchases = Purchase::with('supplier')->latest()->get();

    $totalPurchase = $purchases->sum('total');
    $totalPaid = $purchases->sum('paid');
    $totalDue = $purchases->sum('due');

    return view('purchases.index', compact(
        'purchases',
        'totalPurchase',
        'totalPaid',
        'totalDue'
    ));
}
    // ✅ CREATE FORM
    public function create()
    {
        $last = Purchase::latest()->first();
        $orderNo = $last
            ? 'PO-' . str_pad((int)substr($last->order_no, 3) + 1, 4, '0', STR_PAD_LEFT)
            : 'PO-0001';

        $suppliers = Supplier::all();
        $products  = Product::all();

        return view('purchases.create', compact('orderNo', 'suppliers', 'products'));
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $request->validate([
            'order_no' => 'required',
            'date' => 'required|date',
            'supplier_id' => 'required',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $total = 0;
            foreach ($request->items as $item) {
                $total += $item['quantity'] * $item['unit_price'];
            }

            $purchase = Purchase::create([
                'order_no' => $request->order_no,
                'date' => $request->date,
                'supplier_id' => $request->supplier_id,
                'total' => $total,
                'paid' => 0,
                'due' => $total,
                'status' => 'Pending',
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
               PurchaseItem::create([
        'purchase_id' => $purchase->id,
        'product_id'  => $item['product_id'],
        'quantity'    => $item['quantity'],   
        'unit_price'  => $item['unit_price'],
        'total_price' => $item['quantity'] * $item['unit_price'],
    ]);

                Product::find($item['product_id'])
                    ->increment('stock', $item['quantity']);
            }

            DB::commit();
            return redirect()->route('purchases.index')->with('success', 'Purchase created');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // ✅ SHOW
    public function show($id)
    {
        $purchase = Purchase::with('items.product')->findOrFail($id);
        return view('purchases.show', compact('purchase'));
    }

    // ✅ DELETE
    public function destroy($id)
    {
        Purchase::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}
