<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Purchase;

class CheckPurchaseStatus
{
    public function handle(Request $request, Closure $next)
    {
        // Get purchase ID from route
        $purchaseId = $request->route('purchase');
        
        if ($purchaseId) {
            $purchase = Purchase::find($purchaseId);
            
            // If purchase is completed, restrict editing/deleting
            if ($purchase && $purchase->status == 'Completed') {
                if ($request->isMethod('PUT') || $request->isMethod('PATCH') || 
                    $request->isMethod('DELETE')) {
                    return redirect()->back()
                        ->with('error', 'Completed purchase orders cannot be modified.');
                }
            }
        }
        
        return $next($request);
    }
}