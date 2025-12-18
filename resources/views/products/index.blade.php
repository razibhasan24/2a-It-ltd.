@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="fas fa-box me-2"></i> Products</h3>
                <p class="text-muted mb-0">Manage your products inventory</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Create Product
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
        <form id="filterForm" method="GET" action="{{ route('products.index') }}">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Search products...">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-control select2" id="category" name="category">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="brand" class="form-label">Brand</label>
                    <select class="form-control select2" id="brand" name="brand">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                                {{ $brand }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="stock_filter" class="form-label">Stock</label>
                    <select class="form-control" id="stock_filter" name="stock_filter">
                        <option value="">All</option>
                        <option value="in_stock" {{ request('stock_filter') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                        <option value="out_of_stock" {{ request('stock_filter') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                        <option value="low_stock" {{ request('stock_filter') == 'low_stock' ? 'selected' : '' }}>Low Stock (<10)</option>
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
                <div class="col-md-1 d-flex align-items-end mb-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Products Table Card -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i> Products List
            <span class="badge bg-primary ms-2">{{ $products->total() }}</span>
        </h5>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-download me-2"></i> Export
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('products.export.csv') }}">
                    <i class="fas fa-file-csv me-2"></i> Export to CSV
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
                        <th>Product</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Unit</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $key => $product)
                    <tr>
                        <td>{{ $key + 1 + (($products->currentPage() - 1) * $products->perPage()) }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="rounded me-3" width="40" height="40">
                                @else
                                <div class="avatar-sm bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-box text-white"></i>
                                </div>
                                @endif
                                <div>
                                    <h6 class="mb-0">{{ $product->name }}</h6>
                                    @if($product->description)
                                    <small class="text-muted">{{ Str::limit($product->description, 30) }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $product->brand }}</span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $product->category }}</span>
                        </td>
                        <td>
                            <strong>${{ number_format($product->price, 2) }}</strong>
                        </td>
                        <td>
                            @if($product->stock == 0)
                                <span class="badge bg-danger">Out of Stock</span>
                            @elseif($product->stock < 10)
                                <span class="badge bg-warning">Low ({{ $product->stock }})</span>
                            @else
                                <span class="badge bg-success">{{ $product->stock }}</span>
                            @endif
                        </td>
                        <td>{{ $product->unit }}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('products.show', $product->id) }}" 
                                   class="btn btn-info" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product->id) }}" 
                                   class="btn btn-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-success stock-btn" 
                                        data-id="{{ $product->id }}" 
                                        data-name="{{ $product->name }}"
                                        data-bs-toggle="tooltip" title="Update Stock">
                                    <i class="fas fa-boxes"></i>
                                </button>
                                <button type="button" class="btn btn-danger delete-btn" 
                                        data-id="{{ $product->id }}" 
                                        data-name="{{ $product->name }}"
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
                Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} entries
            </div>
            <div>
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Stock Update Modal -->
<div class="modal fade" id="stockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="stockForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Update stock for: <strong id="productName"></strong></p>
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-control" id="type" name="type" required>
                            <option value="add">Add Stock</option>
                            <option value="subtract">Subtract Stock</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="stock" name="stock" 
                               min="1" required>
                    </div>
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-2"></i>
                            Current stock: <span id="currentStock"></span>
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Stock</button>
                </div>
            </form>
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
                <p>Are you sure you want to delete product "<span id="deleteName"></span>"?</p>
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
        
        // Stock update button click
        $('.stock-btn').click(function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const currentStock = $(this).closest('tr').find('td:nth-child(6) .badge').text().match(/\d+/);
            
            $('#productName').text(name);
            $('#currentStock').text(currentStock ? currentStock[0] : '0');
            $('#stockForm').attr('action', '/products/' + id + '/update-stock');
            $('#stockModal').modal('show');
        });
        
        // Delete button click
        $('.delete-btn').click(function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            
            $('#deleteName').text(name);
            $('#deleteForm').attr('action', '/products/' + id);
            $('#deleteModal').modal('show');
        });
        
        // Auto-submit filter on select change
        $('#per_page, #stock_filter').change(function() {
            $('#filterForm').submit();
        });
        
        // Stock form validation
        $('#stockForm').submit(function(e) {
            const type = $('#type').val();
            const stock = parseInt($('#stock').val());
            const currentStock = parseInt($('#currentStock').text());
            
            if (type === 'subtract' && stock > currentStock) {
                e.preventDefault();
                alert('Cannot subtract more than current stock!');
                return false;
            }
        });
    });
</script>
@endpush
@endsection