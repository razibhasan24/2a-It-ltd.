@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="fas fa-truck me-2"></i> Suppliers</h3>
                <p class="text-muted mb-0">Manage your suppliers</p>
            </div>
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Create Supplier
            </a>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-filter me-2"></i> Filters
        </h5>
    </div>
    <div class="card-body">
        <form id="filterForm" method="GET" action="{{ route('suppliers.index') }}">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Search by name, email, phone...">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control select2" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="per_page" class="form-label">Per Page</label>
                    <select class="form-control" id="per_page" name="per_page">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end mb-3">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-2"></i> Apply Filters
                    </button>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-2"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Suppliers Table Card -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i> Suppliers List
            <span class="badge bg-primary ms-2">{{ $suppliers->total() }}</span>
        </h5>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-download me-2"></i> Export
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('suppliers.export.csv') }}">
                    <i class="fas fa-file-csv me-2"></i> Export to CSV
                </a></li>
                <li><a class="dropdown-item" href="{{ route('suppliers.export.excel') }}">
                    <i class="fas fa-file-excel me-2"></i> Export to Excel
                </a></li>
                <li><a class="dropdown-item" href="#" onclick="window.print()">
                    <i class="fas fa-print me-2"></i> Print
                </a></li>
            </ul>
        </div>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>S/L</th>
                        <th>Name</th>
                        <th>Mobile No.</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suppliers as $key => $supplier)
                    <tr>
                        <td>{{ $key + 1 + (($suppliers->currentPage() - 1) * $suppliers->perPage()) }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <span class="text-white fw-bold">{{ strtoupper(substr($supplier->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $supplier->name }}</h6>
                                    <small class="text-muted">ID: {{ $supplier->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="tel:{{ $supplier->mobile_no }}" class="text-decoration-none">
                                <i class="fas fa-phone me-2"></i>{{ $supplier->mobile_no }}
                            </a>
                        </td>
                        <td>
                            @if($supplier->email)
                            <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                <i class="fas fa-envelope me-2"></i>{{ $supplier->email }}
                            </a>
                            @else
                            <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($supplier->address)
                                <small class="text-muted">{{ Str::limit($supplier->address, 30) }}</small>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge status-badge status-{{ strtolower($supplier->status) }}">
                                {{ $supplier->status }}
                            </span>
                        </td>
                        <td>
                            <small>{{ $supplier->created_at->format('d M, Y') }}</small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('suppliers.show', $supplier->id) }}" 
                                   class="btn btn-info" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('suppliers.edit', $supplier->id) }}" 
                                   class="btn btn-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger delete-btn" 
                                        data-id="{{ $supplier->id }}" 
                                        data-name="{{ $supplier->name }}"
                                        data-bs-toggle="tooltip" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                Showing {{ $suppliers->firstItem() }} to {{ $suppliers->lastItem() }} of {{ $suppliers->total() }} entries
            </div>
            <div>
                {{ $suppliers->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete supplier "<span id="deleteName"></span>"?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Delete button click
        $('.delete-btn').click(function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            
            $('#deleteName').text(name);
            $('#deleteForm').attr('action', '/suppliers/' + id);
            $('#deleteModal').modal('show');
        });
        
        // Auto-submit filter on select change
        $('#per_page').change(function() {
            $('#filterForm').submit();
        });
    });
</script>
@endpush
@endsection