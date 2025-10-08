<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            background-color: #f8f8f8;
            margin: 0; 
            padding: 20px; 
        }
        .receipt-box { 
            max-width: 380px; 
            margin: auto; 
            background: #fff; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .header {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .restaurant-info {
            font-size: 13px;
            color: #777;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        .separator {
            border-top: 2px dashed #555;
            margin: 10px 0;
        }
        .item-header, .item {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-family: 'Courier New', monospace;
            padding: 5px 0;
        }
        .item-header {
            font-weight: bold;
            border-bottom: 2px solid #555;
            padding-bottom: 5px;
        }
        .item span {
            flex: 1;
            text-align: center;
        }
        .item span:first-child { text-align: left; flex: 0.5; } /* Number */
        .item span:nth-child(2) { text-align: left; flex: 2; } /* Item name */
        .item span:nth-child(3) { text-align: right; flex: 1.2; } /* Unit Price */
        .item span:nth-child(4) { text-align: center; flex: 0.8; } /* Qty */
        .item span:last-child { text-align: right; flex: 1.5; } /* Total */
        .total {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        .thank-you {
            margin-top: 15px;
            font-size: 13px;
            color: #555;
        }
    </style>
</head>
<body>
    
    <p><center><strong>Your Reference No:</strong> {{ $order->ReferenceNo }}</center></p>
    <br>
    <div class="receipt-box">
        
        <!-- Header -->
        <div class="header">UkRestro Receipt</div>

        <!-- Restaurant Information -->
        <div class="restaurant-info">
            123 High Street, London, UK<br>
            Phone: +44 20 7946 0123<br>
            Email: support@ukrestro.com
        </div>

        <div class="separator"></div>
        
        <!-- Order Details -->
        <div class="item"><strong>Cashier:</strong> <span>Tharsh</span></div>
        <div class="item"><strong>Invoice No:</strong> <span>#{{ $order->id }}</span></div>
        <div class="item"><strong>Date:</strong> <span>{{ now()->format('d-m-Y h:i A') }}</span></div>
        
        <div class="separator"></div>

        <!-- Order Items Header -->
        <div class="item-header">
            <span>#</span>
            <span>Item</span>
            <span>UnitPrice</span>
            <span>Qty</span>
            <span>Total</span>
        </div>

        <div class="separator"></div>

        <!-- Order Items -->
        @php $grandTotal = 0; $count = 1; @endphp
        @foreach($items as $item)
            @php 
                $itemTotal = $item['quantity'] * $item['price'];
                $grandTotal += $itemTotal;
            @endphp
            <div class="item">
                <span>{{ $count++ }}</span>
                <span>{{ $item['name'] }}</span>
                <span>£{{ number_format($item['price'], 2) }}</span>
                <span>{{ $item['quantity'] }}</span>
                <span>£{{ number_format($itemTotal, 2) }}</span>
            </div>
        @endforeach

        <div class="separator"></div>

        <!-- Total -->
        <div class="total">Total: £{{ number_format($grandTotal, 2) }}</div>
        
        <div class="separator"></div>

        <!-- Thank You Message -->
        <div class="thank-you">
            Thank you for choosing <strong>UkRestro!</strong><br>
            We appreciate your business.
        </div>

    </div>
</body>
</html>
