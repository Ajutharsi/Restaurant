<style>
    body {
        background: url("{{ asset('img/dark.jpg') }}") top center no-repeat;
        color: white;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 90%;
        margin: 20px auto;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #cda45e;
        margin-bottom: 20px;
        font-size: 2rem;
    }

    p {
        font-size: 1.2rem;
        margin-bottom: 5px;
    }

    strong {
        color: #cda45e;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        color: black;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 10px;
    }

    .table thead {
        background-color: #cda45e;
        color: white;
    }

    .table th, .table td {
        padding: 12px;
        text-align: center;
        border: 1px solid #cda45e;
    }

    .table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .table tbody tr:hover {
        background-color: #cda45e;
        color: white;
        transition: 0.3s;
    }

    .total {
        text-align: right;
        font-size: 1.5rem;
        color: white;
        margin-top: 10px;
    }

    .btn-secondary {
        background-color: #cda45e;
        color: white;
        border: none;
        padding: 10px 16px;
        text-decoration: none;
        display: inline-block;
        border-radius: 4px;
        font-weight: bold;
        transition: 0.3s;
        margin-top: 15px;
        display: block;
        text-align: center;
    }

    .btn-secondary:hover {
        background-color: #cda45e;
        color: black;
        transform: scale(1.05);
    }

    @media (max-width: 768px) {
        .table, .table thead, .table tbody, .table th, .table td, .table tr {
            display: block;
            width: 100%;
        }

        .table thead {
            display: none;
        }

        .table tr {
            margin-bottom: 10px;
            display: block;
            border: 1px solid #cda45e;
            border-radius: 5px;
            padding: 10px;
        }

        .table td {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border: none;
        }

        .table td::before {
            content: attr(data-label);
            font-weight: bold;
            color: #cda45e;
        }
    }
   </style>

   

  <div class="container">
    <h2>Order Summery</h2>
    <p><strong>Reference No:</strong> {{ $order->ReferenceNo }}</p>
    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->date)->format('d-m-Y') }}</p>

    <table class="table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($order->SubOrder as $subOrder)
                @php 
                    $itemTotal = $subOrder->Quantity * $subOrder->SubTotal;
                    $grandTotal += $subOrder->SubTotal;
                @endphp
                <tr>
                    <td data-label="Item">{{ $subOrder->TItem->name }}</td>
                    <td data-label="Unit Price">£{{ number_format($subOrder->TItem->price, 2) }}</td>
                    <td data-label="Quantity">{{ $subOrder->Quantity }}</td>
                    <td data-label="Total">£{{ number_format( $subOrder->SubTotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="total">Total: £{{ number_format($grandTotal, 2) }}</h4>

    <a href="{{ route('viewOrderData') }}" class="btn-secondary">Back to Orders</a>
</div>
