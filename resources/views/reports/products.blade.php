@extends('layouts.app')

@section('title', 'Product Reports')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title">
            <h3><i class="fas fa-box me-2"></i> Product Reports</h3>
            <p class="text-muted mb-0">Product sales and inventory analysis reports</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Product Analysis Report</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Product reports feature will be available soon. Currently under development.
        </div>
        
        <div class="text-center py-5">
            <i class="fas fa-chart-pie fa-4x text-muted mb-3"></i>
            <h4>Coming Soon</h4>
            <p class="text-muted">Product sales analytics and inventory reports are being developed.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="fas fa-list me-2"></i> View Products List
            </a>
        </div>
    </div>
</div>
@endsection