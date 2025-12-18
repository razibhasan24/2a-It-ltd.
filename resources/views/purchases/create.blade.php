@extends('layouts.app')

@section('content')
<form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
@csrf

<input type="hidden" name="order_no" value="{{ $orderNo }}">

<div class="mb-3">
    <label>Order No</label>
    <input type="text" class="form-control" value="{{ $orderNo }}" readonly>
</div>

<div class="mb-3">
    <label>Date</label>
    <input type="date" name="date" class="form-control" required>
</div>


<div class="mb-3">
    <label>Supplier</label>
    <select name="supplier_id" class="form-control" required>
        <option value="">Select</option>
        @foreach($suppliers as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
        @endforeach
    </select>
</div>

<table class="table" id="productTable">
    <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th></th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<button type="button" id="addRow" class="btn btn-success btn-sm">Add</button>
<button type="submit" class="btn btn-primary">Save</button>

</form>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
let products = @json($products);
let i = 0;

$('#addRow').click(function(){
    i++;
    $('#productTable tbody').append(`
        <tr>
            <td>
                <select name="items[${i}][product_id]" class="form-control" required>
                    <option value="">Select</option>
                    ${products.map(p=>`<option value="${p.id}">${p.name}</option>`)}
                </select>
            </td>
            <td><input type="number" name="items[${i}][quantity]" class="form-control" required></td>
            <td><input type="number" name="items[${i}][unit_price]" class="form-control" required></td>
            <td><button type="button" class="remove btn btn-danger btn-sm">X</button></td>
        </tr>
    `);
});

$(document).on('click','.remove',function(){
    $(this).closest('tr').remove();
});
</script>
@endpush
