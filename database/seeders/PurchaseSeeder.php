<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class PurchaseSeeder extends Seeder
{
    public function run()
    {
        // Clear existing purchases
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        PurchaseItem::truncate();
        Purchase::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $suppliers = Supplier::where('status', 'Active')->get();
        $products = Product::all();

        // Generate 20 purchase orders
        for ($i = 1; $i <= 20; $i++) {
            $supplier = $suppliers->random();
            
            // Generate order number
            $orderNo = 'PO-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            
            // Random date within last 6 months
            $date = now()->subDays(rand(1, 180))->format('Y-m-d');
            
            // Random status
            $statuses = ['Pending', 'Completed', 'Cancelled'];
            $status = $statuses[array_rand($statuses)];
            
            // Create purchase
            $purchase = Purchase::create([
                'order_no' => $orderNo,
                'date' => $date,
                'supplier_id' => $supplier->id,
                'total' => 0, // Will be calculated
                'paid' => 0,
                'due' => 0,
                'status' => $status,
                'notes' => rand(0, 1) ? 'Urgent delivery required' : 'Standard delivery',
            ]);
            
            // Add 1-5 items to each purchase
            $itemCount = rand(1, 5);
            $totalAmount = 0;
            
            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 20);
                $unitPrice = $product->price * (rand(90, 110) / 100); // Random price +/-10%
                $totalPrice = $quantity * $unitPrice;
                
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
                
                $totalAmount += $totalPrice;
                
                // Update product stock if purchase is completed
                if ($status === 'Completed') {
                    $product->increment('stock', $quantity);
                }
            }
            
            // Calculate payment
            if ($status === 'Completed') {
                $paid = $totalAmount; // Fully paid if completed
                $due = 0;
            } elseif ($status === 'Pending') {
                $paid = $totalAmount * (rand(50, 80) / 100); // 50-80% paid
                $due = $totalAmount - $paid;
            } else {
                $paid = 0; // Cancelled orders have no payment
                $due = $totalAmount;
            }
            
            // Update purchase with calculated values
            $purchase->update([
                'total' => $totalAmount,
                'paid' => $paid,
                'due' => $due,
            ]);
        }
        
        echo "Purchases seeded successfully!\n";
        echo "20 purchase orders created with 1-5 items each.\n";
    }
}