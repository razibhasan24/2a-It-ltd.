@extends('layouts.app')

@section('title', 'Purchase Orders')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">
            <i class="fas fa-shopping-cart text-primary me-2"></i>
            Purchase Orders
        </h3>
        <small class="text-muted">Manage all purchase transactions</small>
    </div>
    <a href="{{ route('purchases.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> New Purchase
    </a>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Purchase</small>
                    <h4 class="fw-bold mb-0">{{ number_format($totalPurchase, 2) }}</h4>
                </div>
                <div class="icon-box bg-primary text-white">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Paid</small>
                    <h4 class="fw-bold mb-0 text-success">{{ number_format($totalPaid, 2) }}</h4>
                </div>
                <div class="icon-box bg-success text-white">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Due</small>
                    <h4 class="fw-bold mb-0 text-danger">{{ number_format($totalDue, 2) }}</h4>
                </div>
                <div class="icon-box bg-danger text-white">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Purchase Table --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0 fw-semibold">Purchase List</h5>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Order No</th>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Paid</th>
                    <th class="text-end">Due</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($purchases as $key => $purchase)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td class="fw-semibold">{{ $purchase->order_no }}</td>
                    <td>{{ \Carbon\Carbon::parse($purchase->date)->format('d M Y') }}</td>
                    <td>{{ optional($purchase->supplier)->name ?? 'N/A' }}</td>
                    <td class="text-end">{{ number_format($purchase->total, 2) }}</td>
                    <td class="text-end text-success">{{ number_format($purchase->paid, 2) }}</td>
                    <td class="text-end text-danger">{{ number_format($purchase->due, 2) }}</td>
                    <td>
                        @if($purchase->status == 'Completed')
                            <span class="badge bg-success">Completed</span>
                        @elseif($purchase->status == 'Pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-secondary">{{ $purchase->status }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('purchases.show', $purchase->id) }}"
                               class="btn btn-outline-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('purchases.destroy', $purchase->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        No purchase records found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('styles')
<style>
.icon-box{
    width:45px;
    height:45px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
}
.table-hover tbody tr:hover{
    background-color:#f9fafb;
}
</style>
@endpush
