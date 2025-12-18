@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-1"><i class="fas fa-tachometer-alt text-primary me-2"></i> Dashboard</h3>
                <small class="text-muted">Overview of your purchase management system</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('purchases.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> New Purchase
                </a>
                <a href="{{ route('suppliers.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-user-plus me-1"></i> New Supplier
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Statistics Cards --}}
<div class="row g-4 mb-4">
    @php
        $cards = [
            ['title'=>'Total Purchases', 'value'=>$stats['total_purchases'], 'icon'=>'fa-file-invoice-dollar', 'color'=>'primary', 'sub'=>"$stats[month_purchases] this month", 'subColor'=>'success'],
            ['title'=>'Total Amount', 'value'=>"$".number_format($stats['total_amount'],2), 'icon'=>'fa-dollar-sign', 'color'=>'success', 'sub'=>"$".number_format($stats['month_amount'],2)." this month", 'subColor'=>'success'],
            ['title'=>'Due Amount', 'value'=>"$".number_format($stats['total_due'],2), 'icon'=>'fa-exclamation-triangle', 'color'=>'warning', 'sub'=>"$stats[pending_purchases] pending", 'subColor'=>'danger'],
            ['title'=>'Total Suppliers', 'value'=>$stats['total_suppliers'], 'icon'=>'fa-truck', 'color'=>'info', 'sub'=>"$stats[active_suppliers] active", 'subColor'=>'success']
        ];
    @endphp

    @foreach($cards as $card)
    <div class="col-xl-3 col-md-6">
        <div class="card shadow-sm h-100 border-0 rounded-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">{{ $card['title'] }}</small>
                    <h3 class="fw-bold mb-1">{{ $card['value'] }}</h3>
                    <small class="text-{{ $card['subColor'] }}">{{ $card['sub'] }}</small>
                </div>
                <div class="icon-box bg-{{ $card['color'] }} text-white shadow rounded-circle d-flex align-items-center justify-content-center">
                    <i class="fas {{ $card['icon'] }} fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Charts and Recent Activities --}}
<div class="row g-4">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-chart-line text-primary me-2"></i> Monthly Purchase Overview</h5>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-chart-pie text-success me-2"></i> Quick Stats</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach([
                        ['label'=>'Completed Orders','value'=>$stats['completed_purchases'],'color'=>'success'],
                        ['label'=>'Pending Orders','value'=>$stats['pending_purchases'],'color'=>'warning'],
                        ['label'=>'Cancelled Orders','value'=>$stats['cancelled_purchases'],'color'=>'danger'],
                        ['label'=>'In-Stock Products','value'=>$stats['in_stock_products'],'color'=>'info'],
                        ['label'=>'Out of Stock','value'=>$stats['out_of_stock_products'],'color'=>'danger'],
                        ['label'=>'Low Stock (<10)','value'=>$stats['low_stock_products'],'color'=>'warning']
                    ] as $stat)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                        {{ $stat['label'] }}
                        <span class="badge bg-{{ $stat['color'] }} rounded-pill">{{ $stat['value'] }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Recent Purchases Table --}}
<div class="row g-4 mt-2">
    <div class="col-xl-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-history text-primary me-2"></i> Recent Purchase Orders</h5>
                <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order No</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPurchases as $purchase)
                            <tr>
                                <td><a href="{{ route('purchases.show', $purchase->id) }}" class="text-decoration-none">{{ $purchase->order_no }}</a></td>
                                <td>{{ \Carbon\Carbon::parse($purchase->date)->format('d M Y') }}</td>
                                <td>{{ $purchase->supplier->name ?? 'N/A' }}</td>
                                <td>${{ number_format($purchase->total, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ strtolower($purchase->status) == 'completed' ? 'success' : (strtolower($purchase->status) == 'pending' ? 'warning text-dark' : 'secondary') }}">
                                        {{ $purchase->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('purchases.print', $purchase->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-print"></i></a>
                                </td>
                            </tr>
                            @endforeach
                            @if(count($recentPurchases) == 0)
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No recent purchases found</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Suppliers --}}
    <div class="col-xl-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-trophy text-warning me-2"></i> Top Suppliers</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach($topSuppliers as $supplier)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                        <div>
                            <h6 class="mb-0">{{ $supplier->name }}</h6>
                            <small class="text-muted">{{ $supplier->mobile_no }}</small>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">${{ number_format($supplier->purchases_sum_total, 2) }}</div>
                            <small class="text-muted">{{ $supplier->purchases_count }} orders</small>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@php
    $chartMonths = $months ?? [];
    $chartAmounts = $amounts ?? [];
@endphp

@push('scripts')
<script>
    const ctx = document.getElementById('monthlyChart').getContext('2d');

    @if(!empty($chartMonths) && !empty($chartAmounts))
    const monthlyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartMonths),
            datasets: [{
                label: 'Purchase Amount ($)',
                data: @json($chartAmounts),
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => '$'+v } },
                x: { grid: { display: false } }
            }
        }
    });
    @else
    ctx.font = '16px Arial';
    ctx.fillStyle = '#666';
    ctx.textAlign = 'center';
    ctx.fillText('No purchase data available', ctx.canvas.width/2, ctx.canvas.height/2);
    @endif
</script>
@endpush

@push('styles')
<style>
.icon-box {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}
.card:hover { transform: translateY(-3px); transition: all 0.2s ease-in-out; }
.status-completed { background-color: #28a745; color: #fff; }
.status-pending { background-color: #ffc107; color: #212529; }
.status-cancelled { background-color: #dc3545; color: #fff; }
</style>
@endpush
@endsection
