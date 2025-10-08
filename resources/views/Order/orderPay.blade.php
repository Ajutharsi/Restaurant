<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Order Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: "Open Sans", sans-serif;
            background-color: black;
            color: white;
        }

        .form-control {
            background-color: #222;
            border: 1px solid #cda45e;
            color: white;
        }

        .form-control:focus {
            background-color: #333;
            border-color: #cda45e;
            box-shadow: 0 0 10px rgba(205, 164, 94, 0.7);
        }

        .btn-custom {
            background-color: #cda45e;
            color: black;
            font-weight: bold;
            border: none;
            transition: 0.3s ease-in-out;
        }

        .btn-custom:hover {
            background-color: #b58e48;
            color: white;
        }

        .receipt-container {
            border: 2px solid #cda45e;
            padding: 15px;
            border-radius: 10px;
            background-color: #222;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            color: white;
            width: 100%;
        }

        .table th {
            background-color: #cda45e;
            color: black;
            text-align: center;
            padding: 10px;
        }

        .table td {
            text-align: center;
            vertical-align: middle;
            padding: 10px;
        }

        .table img {
            max-width: 50px;
            height: auto;
            border-radius: 5px;
        }

        .text-muted {
            color: #cda45e !important;
        }

    </style>
</head>
<body>
    



<div class="container mt-5">
    <div class="row justify-content-center">

        <!-- Left Side: Email Input -->
        <div class="col-md-5">
        
            <form action="" method="POST" enctype="multipart/form-data" class="p-4 shadow rounded bg-dark">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label"><strong>Your Email Address</strong></label>
                    <input type="email" name="email" id="email" class="form-control" required placeholder="example@email.com" style="color: white;">

                    <small class="text-muted">You'll receive receipts and notifications at this email.</small>
                </div>
               
                <button type="submit" id="checkout-btn" class="btn btn-custom w-100 mt-3">Continue</button>       
               
            </form>
            <a href="{{ route('order.index') }}" class="btn btn-custom w-100 mt-3">Back To Order</a>
          
           
        </div>


        <!-- Right Side: Order Summary -->

        <div class="col-md-6">
            <div class="receipt-container">
                <h3 class="text-center mb-3">Order Summary</h3>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody id="cart-items"></tbody>
                        <tfoot>
                        <tr>
                                <td colspan="2"></td>
                                <td><strong>VAT</strong></td>
                                <td><span id="vat">£0.00</span></td>
                            </tr>
                            
                            <tr>
                                <td colspan="2"></td>
                                <td><strong>Subtotal</strong></td>
                                <td><span id="subtotal">£0.00</span></td>
                            </tr>
                           
                        </tfoot>
                    </table>
                    
                    <a href="{{ route('AddToCart') }}" class="btn btn-custom w-100 mt-3">Edit Order</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let cartContainer = document.getElementById("cart-items");
    let subtotalElement = document.getElementById("subtotal");

    function updateCart() {
        cartContainer.innerHTML = "";
        let subtotal = 0;

        cart.forEach((item, index) => {
            let itemTotal = item.price * item.quantity;
            subtotal += itemTotal;

            cartContainer.innerHTML += `
                <tr>
                    <td><img src="${item.image}" width="50"></td>
                    <td>${item.name}</td>
                    <td>${item.quantity}</td>
                    <td>£${itemTotal.toFixed(2)}</td>
                </tr>`;
        });

        subtotalElement.textContent = `£${subtotal.toFixed(2)}`;
        localStorage.setItem("cart", JSON.stringify(cart));
    }

    updateCart();
});
</script>


<!-- after Continue Button -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkoutForm = document.querySelector("form"); 
    const cart = JSON.parse(localStorage.getItem("cart")) || [];

    checkoutForm.addEventListener("submit", function(event) {
        event.preventDefault(); 

        const isConfirmed = confirm("Are you sure you want to Confirm this order?");
        if (!isConfirmed) {
            console.log("Checkout canceled by the user.");
            return;
        }

        // Collect cart data
        let orderItems = cart.map(item => ({
            id: item.id,
            name: item.name,
            quantity: item.quantity,
            price: item.price
        }));

        // Get total price
        const subtotalElement = document.getElementById("subtotal");
        const totalPrice = parseFloat(subtotalElement.textContent.replace("£", ""));

        // Get CSRF token from the hidden input in the form
        const csrfToken = document.querySelector("input[name='_token']").value;
        const email = document.getElementById("email").value;
       

        // Send data to Laravel controller via AJAX
        fetch("/store-Morder", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
                email: email,
                order_items: orderItems,
                total: totalPrice,
                order_type: sessionStorage.getItem('order_type') || 0
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            localStorage.removeItem("cart"); 
            sessionStorage.removeItem("order_type");
            alert("Order Sent Successfully!");
            window.location.href = "{{ route('index') }}";
          
        })
        .catch(error => console.error("Error:", error));
    });
    // Delete Confirmation Popup
    window.removeItem = function(index) {
        const isDeleteConfirmed = confirm("Are you sure you want to remove this item?");
        if (!isDeleteConfirmed) {
            return;
        }
        
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        updateCart();
    };
});
</script>

</body>
</html>
