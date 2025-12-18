@extends('layouts.app')

@section('title', 'Purchase Reports')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="fas fa-chart-bar me-2"></i> Purchase Reports</h3>
                <p class="text-muted mb-0">Generate and view purchase reports</p>
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-2"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" id="exportPdf">
                        <i class="fas fa-file-pdf me-2"></i> Export as PDF
                    </a></li>
                    <li><a class="dropdown-item" href="#" id="exportExcel">
                        <i class="fas fa-file-excel me-2"></i> Export as Excel
                    </a></li>
                    <li><a class="dropdown-item" href="#" id="exportCsv">
                        <i class="fas fa-file-csv me-2"></i> Export as CSV
                    </a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-filter me-2"></i> Report Filters
        </h5>
    </div>
    <div class="card-body">
        <form id="reportFilterForm">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="report_type" class="form-label">Report Type</label>
                    <select class="form-control" id="report_type" name="report_type">
                        <option value="daily">Daily Report</option>
                        <option value="weekly">Weekly Report</option>
                        <option value="monthly" selected>Monthly Report</option>
                        <option value="yearly">Yearly Report</option>
                        <option value="custom">Custom Date Range</option>
                    </select>
                </div>
                
                <div class="col-md-3 mb-3" id="monthField">
                    <label for="month" class="form-label">Month</label>
                    <select class="form-control" id="month" name="month">
                        @php
                            $months = [
                                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                            ];
                        @endphp
                        @foreach($months as $key => $month)
                            <option value="{{ $key }}" {{ date('n') == $key ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2 mb-3" id="yearField">
                    <label for="year" class="form-label">Year</label>
                    <select class="form-control" id="year" name="year">
                        @for($i = date('Y'); $i >= 2020; $i--)
                            <option value="{{ $i }}" {{ date('Y') == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
                
                <div class="col-md-4 mb-3" id="customDateField" style="display: none;">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control datepicker" id="start_date" name="start_date" 
                                   value="{{ date('Y-m-01') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control datepicker" id="end_date" name="end_date" 
                                   value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-2 mb-3">
                    <label for="supplier_id" class="form-label">Supplier</label>
                    <select class="form-control select2" id="supplier_id" name="supplier_id">
                        <option value="">All Suppliers</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                
                <div class="col-md-3 d-flex align-items-end mb-3">
                    <button type="submit" class="btn btn-primary me-2 w-100">
                        <i class="fas fa-search me-2"></i> Generate Report
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Report Summary -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Orders</h6>
                        <h3 class="mb-0" id="totalOrders">0</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-invoice fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Amount</h6>
                        <h3 class="mb-0" id="totalAmount">$0.00</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Paid</h6>
                        <h3 class="mb-0" id="totalPaid">$0.00</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Due</h6>
                        <h3 class="mb-0" id="totalDue">$0.00</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row mb-4">
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line me-2"></i> Purchase Trend
                </h5>
            </div>
            <div class="card-body">
                <canvas id="purchaseChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i> Status Distribution
                </h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Report Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i> Detailed Report
        </h5>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-columns me-2"></i> Columns
            </button>
            <ul class="dropdown-menu dropdown-menu-end" id="columnToggle">
                <li><a class="dropdown-item" href="#" data-column="0">
                    <input type="checkbox" checked> Order No
                </a></li>
                <li><a class="dropdown-item" href="#" data-column="1">
                    <input type="checkbox" checked> Date
                </a></li>
                <li><a class="dropdown-item" href="#" data-column="2">
                    <input type="checkbox" checked> Supplier
                </a></li>
                <li><a class="dropdown-item" href="#" data-column="3">
                    <input type="checkbox" checked> Total
                </a></li>
                <li><a class="dropdown-item" href="#" data-column="4">
                    <input type="checkbox" checked> Paid
                </a></li>
                <li><a class="dropdown-item" href="#" data-column="5">
                    <input type="checkbox" checked> Due
                </a></li>
                <li><a class="dropdown-item" href="#" data-column="6">
                    <input type="checkbox" checked> Status
                </a></li>
            </ul>
        </div>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable" id="reportTable">
                <thead>
                    <tr>
                        <th>Order No</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="reportData">
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>
        
        <!-- Pagination will be loaded via AJAX -->
        <div id="reportPagination" class="d-flex justify-content-between align-items-center mt-3"></div>
    </div>
</div>

<!-- Loading Spinner -->
<div id="loadingSpinner" class="text-center" style="display: none;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="mt-2">Generating report...</p>
</div>

@push('styles')
<style>
    .report-card {
        transition: all 0.3s;
    }
    
    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .chart-container {
        position: relative;
        height: 300px;
    }
    
    .highlight-row {
        background-color: #f8f9fa !important;
        border-left: 4px solid #3498db;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function() {
        // Initialize datepicker
        $('.datepicker').flatpickr({
            dateFormat: "Y-m-d",
        });
        
        // Initialize select2
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
        
        // Report type change handler
        $('#report_type').change(function() {
            const type = $(this).val();
            
            if (type === 'custom') {
                $('#monthField').hide();
                $('#yearField').hide();
                $('#customDateField').show();
            } else {
                $('#monthField').show();
                $('#yearField').show();
                $('#customDateField').hide();
            }
        });
        
        // Form submission handler
        $('#reportFilterForm').submit(function(e) {
            e.preventDefault();
            generateReport();
        });
        
        // Export handlers
        $('#exportPdf').click(function(e) {
            e.preventDefault();
            exportReport('pdf');
        });
        
        $('#exportExcel').click(function(e) {
            e.preventDefault();
            exportReport('excel');
        });
        
        $('#exportCsv').click(function(e) {
            e.preventDefault();
            exportReport('csv');
        });
        
        // Generate initial report
        generateReport();
        
        // Column toggle functionality
        $('#columnToggle a').click(function(e) {
            e.preventDefault();
            const column = $(this).data('column');
            const checkbox = $(this).find('input[type="checkbox"]');
            const table = $('#reportTable').DataTable();
            
            const columnIndex = column;
            const columnVisible = table.column(columnIndex).visible();
            
            table.column(columnIndex).visible(!columnVisible);
            checkbox.prop('checked', !columnVisible);
        });
    });
    
    // Global chart variables
    let purchaseChart = null;
    let statusChart = null;
    
    function generateReport() {
        const formData = $('#reportFilterForm').serialize();
        
        // Show loading spinner
        $('#loadingSpinner').show();
        $('.card-body').hide();
        
        $.ajax({
            url: '{{ route("reports.generate") }}',
            type: 'GET',
            data: formData,
            success: function(response) {
                // Update summary cards
                $('#totalOrders').text(response.summary.total_orders);
                $('#totalAmount').text('$' + parseFloat(response.summary.total_amount).toFixed(2));
                $('#totalPaid').text('$' + parseFloat(response.summary.total_paid).toFixed(2));
                $('#totalDue').text('$' + parseFloat(response.summary.total_due).toFixed(2));
                
                // Update table data
                updateTableData(response.data);
                
                // Update charts
                updateCharts(response.charts);
                
                // Hide loading spinner
                $('#loadingSpinner').hide();
                $('.card-body').show();
            },
            error: function(xhr) {
                console.error('Error generating report:', xhr);
                $('#loadingSpinner').hide();
                $('.card-body').show();
                alert('Error generating report. Please try again.');
            }
        });
    }
    
    function updateTableData(data) {
        const tbody = $('#reportData');
        tbody.empty();
        
        if (data.length === 0) {
            tbody.html(`
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                        <p>No data found for the selected filters.</p>
                    </td>
                </tr>
            `);
            return;
        }
        
        data.forEach(function(item, index) {
            const statusClass = item.status.toLowerCase();
            const row = `
                <tr class="${index % 5 === 0 ? 'highlight-row' : ''}">
                    <td>
                        <a href="/purchases/${item.id}" class="text-primary fw-bold">
                            ${item.order_no}
                        </a>
                    </td>
                    <td>${item.date}</td>
                    <td>${item.supplier_name}</td>
                    <td class="fw-bold">$${parseFloat(item.total).toFixed(2)}</td>
                    <td class="text-success">$${parseFloat(item.paid).toFixed(2)}</td>
                    <td class="${item.due > 0 ? 'text-danger fw-bold' : 'text-success'}">
                        $${parseFloat(item.due).toFixed(2)}
                    </td>
                    <td>
                        <span class="badge status-badge status-${statusClass}">
                            ${item.status}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="/purchases/${item.id}" class="btn btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/purchases/${item.id}/print" class="btn btn-secondary" title="Print">
                                <i class="fas fa-print"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
        
        // Initialize DataTable if not already initialized
        if (!$.fn.DataTable.isDataTable('#reportTable')) {
            $('#reportTable').DataTable({
                pageLength: 10,
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search..."
                }
            });
        }
    }
    
    function updateCharts(chartData) {
        // Update Purchase Trend Chart
        const purchaseCtx = document.getElementById('purchaseChart').getContext('2d');
        
        if (purchaseChart) {
            purchaseChart.destroy();
        }
        
        purchaseChart = new Chart(purchaseCtx, {
            type: 'line',
            data: {
                labels: chartData.trend.labels,
                datasets: [{
                    label: 'Purchase Amount ($)',
                    data: chartData.trend.data,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        
        // Update Status Distribution Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        
        if (statusChart) {
            statusChart.destroy();
        }
        
        statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: chartData.status.labels,
                datasets: [{
                    data: chartData.status.data,
                    backgroundColor: [
                        '#ffc107', // Pending - yellow
                        '#28a745', // Completed - green
                        '#dc3545'  // Cancelled - red
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
    
    function exportReport(format) {
        const formData = $('#reportFilterForm').serialize();
        
        let url = '{{ route("reports.export") }}?' + formData + '&format=' + format;
        
        // Open in new tab for PDF
        if (format === 'pdf') {
            window.open(url, '_blank');
        } else {
            // Download for Excel/CSV
            const a = document.createElement('a');
            a.href = url;
            a.download = 'purchase_report_' + new Date().toISOString().slice(0,10) + '.' + format;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
    }
</script>
@endpush
@endsection