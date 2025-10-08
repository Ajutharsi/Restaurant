<html>
<body>
    <h1>Order Details for Order ID: {{ $order->id }}</h1>

    <p><strong>Reference No:</strong> {{ $order->ReferenceNo }}</p>
    <p><strong>Order Type:</strong> {{ $order->order_type == 1 ? 'Delivery' : 'Pickup' }}</p>
    <p><strong>Date:</strong> {{ $order->date->format('Y-m-d H:i:s') }}</p>

    <h3>Items:</h3>
<ul>
    @php $grandTotal = 0; @endphp
    @foreach ($items as $item)
        @php 
            $itemTotal = $item['quantity'] * $item['price']; 
            $grandTotal += $itemTotal;
        @endphp
        <li>
            {{ $item['name'] }} - 
            Quantity: {{ $item['quantity'] }} - 
            Unit Price: £{{ number_format($item['price'], 2) }} - 
            Total: £{{ number_format($itemTotal, 2) }}
        </li>
    @endforeach
</ul>

<p><strong>Total Amount:</strong> £{{ number_format($grandTotal, 2) }}</p>

</body>
</html>
