@extends('layouts.app')

@section('title', 'View Purchase Order')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">
            <i class="fas fa-file-invoice-dollar text-primary me-2"></i>
            Purchase Order #{{ $purchase->order_no }}
        </h3>
        <small class="text-muted">Details of this purchase transaction</small>
    </div>
    <div>
        <a href="{{ route('purchases.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i> Back to List
        </a>
        <button onclick="printPurchase()" class="btn btn-success">
            <i class="fas fa-print me-1"></i> Print
        </button>
    </div>
</div>

<div id="purchaseContent">

    {{-- Purchase Info Card --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <h6 class="text-muted">Order No</h6>
                    <p class="fw-semibold">{{ $purchase->order_no }}</p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Date</h6>
                    <p>{{ \Carbon\Carbon::parse($purchase->date)->format('d M Y') }}</p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Supplier</h6>
                    <p>{{ optional($purchase->supplier)->name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Status</h6>
                    @if($purchase->status == 'Completed')
                        <span class="badge bg-success">Completed</span>
                    @elseif($purchase->status == 'Pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @else
                        <span class="badge bg-secondary">{{ $purchase->status }}</span>
                    @endif
                </div>
                <div class="col-12">
                    <h6 class="text-muted">Notes</h6>
                    <p>{{ $purchase->notes ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Products Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-semibold">Products</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th class="text-end">Quantity</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchase->items as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ optional($item->product)->name ?? 'N/A' }}</td>
                        <td class="text-end">{{ $item->quantity }}</td>
                        <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end">{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total:</th>
                        <th class="text-end">{{ number_format($purchase->total, 2) }}</th>
                    </tr>
                    <tr>
                        <th colspan="4" class="text-end">Paid:</th>
                        <th class="text-end text-success">{{ number_format($purchase->paid, 2) }}</th>
                    </tr>
                    <tr>
                        <th colspan="4" class="text-end">Due:</th>
                        <th class="text-end text-danger">{{ number_format($purchase->due, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
.table-hover tbody tr:hover{
    background-color:#f9fafb;
}

@media print {
    body * {
        visibility: hidden;
    }
    #purchaseContent, #purchaseContent * {
        visibility: visible;
    }
    #purchaseContent {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn, .btn * {
        display: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
function printPurchase() {
    window.print();
}
</script>
@endpush
