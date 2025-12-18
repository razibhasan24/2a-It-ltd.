<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order - {{ $purchase->order_no }}</title>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
        }
        
        .invoice-header {
            border-bottom: 2px solid #3498db;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-info {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .company-info h2 {
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .company-info p {
            color: #666;
            margin-bottom: 3px;
        }
        
        .invoice-title {
            text-align: center;
            background: #3498db;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .invoice-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .detail-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        
        .detail-box h4 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .detail-box p {
            margin-bottom: 5px;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .products-table th {
            background: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        .products-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        .products-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .products-table tr:hover {
            background: #e9ecef;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ddd;
        }
        
        .total {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .notes-section {
            margin-bottom: 30px;
        }
        
        .notes-section h4 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .notes-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            min-height: 100px;
        }
        
        .footer {
            border-top: 2px solid #3498db;
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            color: #666;
        }
        
        .signature-section {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            margin-top: 60px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        
        .signature-box {
            text-align: center;
        }
        
        .signature-line {
            width: 200px;
            height: 1px;
            background: #333;
            margin: 40px auto 10px;
        }
        
        .print-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            z-index: 1000;
        }
        
        .print-btn:hover {
            background: #2980b9;
        }
        
        @media print {
            .print-btn {
                display: none;
            }
            
            .invoice-container {
                padding: 0;
            }
            
            body {
                font-size: 12px;
            }
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-pending {
            background: #ffc107;
            color: #333;
        }
        
        .status-completed {
            background: #28a745;
            color: white;
        }
        
        .status-cancelled {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Company Header -->
        <div class="company-info">
            <h2>Purchase Management System</h2>
            <p>123 Business Street, City, Country</p>
            <p>Phone: (123) 456-7890 | Email: info@pms.com</p>
            <p>Website: www.pms.com</p>
        </div>
        
        <!-- Invoice Title -->
        <div class="invoice-title">
            <h1>PURCHASE ORDER</h1>
            <h3>Order No: {{ $purchase->order_no }}</h3>
        </div>
        
        <!-- Invoice Details -->
        <div class="invoice-details">
            <div class="detail-box">
                <h4>Supplier Information</h4>
                <p><strong>Name:</strong> {{ $purchase->supplier->name }}</p>
                <p><strong>Phone:</strong> {{ $purchase->supplier->mobile_no }}</p>
                @if($purchase->supplier->email)
                <p><strong>Email:</strong> {{ $purchase->supplier->email }}</p>
                @endif
                @if($purchase->supplier->address)
                <p><strong>Address:</strong> {{ $purchase->supplier->address }}</p>
                @endif
            </div>
            
            <div class="detail-box">
                <h4>Order Information</h4>
                <p><strong>Order Date:</strong> {{ $purchase->date }}</p>
                <p><strong>Print Date:</strong> {{ date('Y-m-d') }}</p>
                <p><strong>Status:</strong> 
                    <span class="status-badge status-{{ strtolower($purchase->status) }}">
                        {{ $purchase->status }}
                    </span>
                </p>
            </div>
        </div>
        
        <!-- Products Table -->
        <table class="products-table">
            <thead>
                <tr>
                    <th>S/L</th>
                    <th>Product Details</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchase->items as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <strong>{{ $item->product->name }}</strong><br>
                        <small>Brand: {{ $item->product->brand }}</small><br>
                        <small>Category: {{ $item->product->category }}</small>
                    </td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">${{ number_format($item->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Summary -->
        <div class="summary">
            <div class="summary-box">
                <h4>Payment Summary</h4>
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span>${{ number_format($purchase->total, 2) }}</span>
                </div>
                <div class="summary-item">
                    <span>Paid Amount:</span>
                    <span>${{ number_format($purchase->paid, 2) }}</span>
                </div>
                <div class="summary-item">
                    <span>Due Amount:</span>
                    <span>${{ number_format($purchase->due, 2) }}</span>
                </div>
                <div class="summary-item total">
                    <span>Grand Total:</span>
                    <span>${{ number_format($purchase->total, 2) }}</span>
                </div>
            </div>
            
            <div class="summary-box">
                <h4>Payment Terms</h4>
                <div class="summary-item">
                    <span>Payment Method:</span>
                    <span>Bank Transfer</span>
                </div>
                <div class="summary-item">
                    <span>Payment Due:</span>
                    <span>30 Days</span>
                </div>
                <div class="summary-item">
                    <span>Tax:</span>
                    <span>0%</span>
                </div>
                <div class="summary-item">
                    <span>Discount:</span>
                    <span>0%</span>
                </div>
            </div>
        </div>
        
        <!-- Notes -->
        @if($purchase->notes)
        <div class="notes-section">
            <h4>Notes</h4>
            <div class="notes-content">
                {{ $purchase->notes }}
            </div>
        </div>
        @endif
        
        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <h4>Prepared By</h4>
                <div class="signature-line"></div>
                <p>Name: ___________________</p>
                <p>Signature: ________________</p>
                <p>Date: ____________________</p>
            </div>
            
            <div class="signature-box">
                <h4>Authorized By</h4>
                <div class="signature-line"></div>
                <p>Name: ___________________</p>
                <p>Signature: ________________</p>
                <p>Date: ____________________</p>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your business!</p>
            <p>This is a computer-generated document. No signature is required.</p>
            <p>Page 1 of 1</p>
        </div>
    </div>
    
    <!-- Print Button -->
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> Print Invoice
    </button>
    
    <script>
        // Auto print after page load (optional)
        window.onload = function() {
            // Uncomment below line to auto-print
            // window.print();
        };
        
        // Close window after print
        window.onafterprint = function() {
            // window.close();
        };
    </script>
</body>
</html>