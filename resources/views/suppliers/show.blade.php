@extends('layouts.app')

@section('title', 'View Supplier')

@section('content')

{{-- Page Header --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center page-title">
            <div>
                <h3><i class="fas fa-user me-2"></i> Supplier Details</h3>
                <p class="text-muted mb-0">Detailed information of the supplier</p>
            </div>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to List
            </a>
        </div>
    </div>
</div>

{{-- Supplier Information Card --}}
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm border-0">
            <div class="card-header">
                <h5 class="card-title mb-0">Supplier Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Name</h6>
                        <p class="fw-semibold">{{ $supplier->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Mobile No.</h6>
                        <p class="fw-semibold">{{ $supplier->mobile_no }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Email</h6>
                        <p>{{ $supplier->email ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Status</h6>
                        @if($supplier->status == 'Active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                    <div class="col-12">
                        <h6 class="text-muted">Address</h6>
                        <p>{{ $supplier->address ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Supplier Purchases Summary --}}
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Purchases Summary</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light border-0 shadow-sm">
                            <div class="card-body">
                                <small class="text-muted">Total Orders</small>
                                <h4 class="fw-bold mb-0">{{ $supplier->purchases_count ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light border-0 shadow-sm">
                            <div class="card-body">
                                <small class="text-muted">Total Purchase Amount</small>
                                <h4 class="fw-bold mb-0">${{ number_format($supplier->purchases_sum_total ?? 0, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light border-0 shadow-sm">
                            <div class="card-body">
                                <small class="text-muted">Pending Amount</small>
                                <h4 class="fw-bold mb-0 text-danger">${{ number_format($supplier->purchases_sum_due ?? 0, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Purchases Table --}}
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Purchases</h5>
                <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Order No</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Due</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($supplier->purchases as $key => $purchase)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $purchase->order_no }}</td>
                            <td>{{ \Carbon\Carbon::parse($purchase->date)->format('d M Y') }}</td>
                            <td>${{ number_format($purchase->total, 2) }}</td>
                            <td class="text-success">${{ number_format($purchase->paid, 2) }}</td>
                            <td class="text-danger">${{ number_format($purchase->due, 2) }}</td>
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
                                <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('purchases.print', $purchase->id) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                No purchase records found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
.table-hover tbody tr:hover {
    background-color: #f9fafb;
}
</style>
@endpush
