<style>
    body {
        background: url("../img/dark.jpg") top center;
        color: white;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 90%;
        margin: 20px auto;
        padding: 20px;
        position: relative;
    }

    h2 {
        text-align: center;
        color: #cda45e;
        margin-bottom: 20px;
        font-size: 2rem;
    }

    .search-container {
        position: absolute;
        top: 0;
        right: 0;
        margin: 10px;
    }

    .search-input {
        width: 250px;
        padding: 8px;
        border: 2px solid #cda45e;
        border-radius: 5px;
        font-size: 1rem;
        outline: none;
        text-align: center;
        background-color: white;
        color: black;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        color: black;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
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

    .btn-primary {
        background-color: #cda45e;
        color: white;
        border: none;
        padding: 8px 16px;
        text-decoration: none;
        display: inline-block;
        border-radius: 4px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: white;
        color: black;
        transform: scale(1.05);
    }

    .back-button-container {
        width: 100%;
        margin-bottom: 10px;
    }

    .back-button {
        float: left;
        font-size: 1rem;
    }

    @media (max-width: 768px) {
        .search-container {
            position: static;
            text-align: center;
            margin-bottom: 10px;
        }

        .search-input {
            width: 100%;
            max-width: 250px;
        }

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

        .back-button {
            width: 100%;
            float: none;
            text-align: center;
        }
    }
</style>


<div class="container">

    <!-- Back Button -->
    <div class="back-button-container">
        <a href="{{ route('items.view') }}" class="btn-primary back-button">Back to Dashboard</a>
    </div>
    <br>

    <!-- Search Bar (Top Right) -->
    <div class="search-container">
        <input type="text" id="searchOrder" class="search-input" placeholder="Search by Order ID">
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Type</th>
                <th>Date</th>
                <th>Summary</th>
            </tr>
        </thead>
        <tbody id="orderTable">
            @foreach($orders as $order)
                <tr>
                    <td data-label="Order ID">{{ $order->id }}</td>               
                    <td data-label="Type">{{ $order->order_type == 0 ? 'Pickup' : 'Delivery' }}</td>
                    <td data-label="Date">{{ \Carbon\Carbon::parse($order->date)->format('d-m-Y') }}</td>            
                    <td data-label="Receipt">
                        <a href="{{ route('SubOrder', $order->id) }}" class="btn-primary">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    document.getElementById('searchOrder').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#orderTable tr');

        rows.forEach(row => {
            let orderId = row.cells[0].textContent.toLowerCase();
            row.style.display = orderId.includes(filter) ? '' : 'none';
        });
    });
</script>
