@extends('layouts.app')

@section('title', 'Supplier Reports')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title">
            <h3><i class="fas fa-truck me-2"></i> Supplier Reports</h3>
            <p class="text-muted mb-0">Supplier performance and analysis reports</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Supplier Performance Report</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Supplier reports feature will be available soon. Currently under development.
        </div>
        
        <div class="text-center py-5">
            <i class="fas fa-chart-line fa-4x text-muted mb-3"></i>
            <h4>Coming Soon</h4>
            <p class="text-muted">Supplier performance analytics and reports are being developed.</p>
            <a href="{{ route('suppliers.index') }}" class="btn btn-primary">
                <i class="fas fa-list me-2"></i> View Suppliers List
            </a>
        </div>
    </div>
</div>
@endsection