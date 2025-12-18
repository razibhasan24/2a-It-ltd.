@extends('layouts.app')

@section('title', 'View Product')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="fas fa-eye me-2"></i> View Product</h3>
                <p class="text-muted mb-0">Product details and information</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to List
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Product Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Product Image -->
                    <div class="col-md-4 text-center mb-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="img-fluid rounded" 
                                 style="max-height: 250px;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                 style="height: 250px; width: 100%;">
                                <i class="fas fa-box fa-5x text-secondary"></i>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Product Information -->
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Product Name</th>
                                <td>{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <th>Brand</th>
                                <td>{{ $product->brand }}</td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td>
                                    <span class="badge bg-secondary">{{ $product->category }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Unit</th>
                                <td>{{ $product->unit }}</td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td class="fw-bold">${{ number_format($product->price, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Stock Quantity</th>
                                <td>
                                    @if($product->stock == 0)
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @elseif($product->stock < 10)
                                        <span class="badge bg-warning">Low Stock ({{ $product->stock }})</span>
                                    @else
                                        <span class="badge bg-success">{{ $product->stock }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $product->created_at->format('d M, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated</th>
                                <td>{{ $product->updated_at->format('d M, Y h:i A') }}</td>
                            </tr>
                        </table>
                        
                        @if($product->description)
                            <div class="mt-3">
                                <h6>Description:</h6>
                                <p class="text-muted">{{ $product->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list me-2"></i> Back to List
                    </a>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i> Edit Product
                    </a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Are you sure you want to delete this product?')">
                            <i class="fas fa-trash me-2"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Stock History (Optional - if you have stock_history table) -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-boxes fa-3x mb-3"></i>
                                <h5>Update Stock</h5>
                                <p class="mb-0">Add or subtract stock quantity</p>
                                <button class="btn btn-light mt-3" data-bs-toggle="modal" data-bs-target="#stockModal">
                                    Update Now
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-copy fa-3x mb-3"></i>
                                <h5>Duplicate Product</h5>
                                <p class="mb-0">Create similar product</p>
                                <a href="{{ route('products.create') }}?duplicate={{ $product->id }}" class="btn btn-light mt-3">
                                    Duplicate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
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
            <form action="{{ route('products.update-stock', $product->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Update stock for: <strong>{{ $product->name }}</strong></p>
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
                            Current stock: <span class="fw-bold">{{ $product->stock }}</span>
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

@push('scripts')
<script>
    $(document).ready(function() {
        // Stock form validation
        $('form[action*="update-stock"]').submit(function(e) {
            const type = $('#type').val();
            const stock = parseInt($('#stock').val());
            const currentStock = parseInt("{{ $product->stock }}");
            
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