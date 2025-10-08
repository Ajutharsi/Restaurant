<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Uk Restro New</title>

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Playfair+Display:400,500,600,700|Poppins:300,400,500,600,700" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">

  <style>
    body {
      font-family: "Open Sans", sans-serif;
      background-color: black;
    }

    .container {
      padding-top: 120px;
    }

    .receipt-container {
      display: flex;
      justify-content
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding-bottom: 240px;
    }

    .receipt {
      background: white;
      width: 100%;
      max-width: 800px;
      padding: 10px;
      border-radius: 10px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    .table-responsive {
      overflow-x: auto;
    }

    .receipt-table {
      width: 100%;
      border-collapse: collapse;
    }

    .receipt-table th, .receipt-table td {
      padding: 10px;
      text-align: center;
    }

    .receipt-table th {
      background: #f4f4f4;
    }

    .quantity-controls {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .quantity-controls button {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: none;
      background: #cda45e;
      color: white;
      font-weight: bold;
      cursor: pointer;
    }

    .subtotal-section {
      text-align: right;
      font-weight: bold;
      font-size: 18px;
      margin-top: 10px;
      color: black;
    }

    .subtotal-btn, .clear-btn {
      background: #cda45e;
      color: white;
      padding: 10px 20px;
      border: none;
      cursor: pointer;
      border-radius: 5px;
      width: 100%;
      margin-top: 15px;
    }

    .clear-btn {
      background: #dc3545;
    }

    .receipt-table th, .receipt-table td {
      color: black !important;
    }

    .remove-btn {
      background: none;
      border: none;
      cursor: pointer;
      font-size: 18px;
      color: red;
    }

    img {
      max-width: 50px;
      height: auto;
    }

    /* Mobile responsiveness */
    @media (max-width: 768px) {
      .receipt {
        padding: 15px;
      }

      .quantity-controls button {
        width: 25px;
        height: 25px;
      }

      .subtotal-section {
        font-size: 16px;
      }
    }

  </style>
</head>

<body>


  <!-- ======= Header ======= -->
  <header id="header" class="d-flex align-items-center">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">
      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero"></a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav>

      <div class="header-buttons">
      <a href="{{ route('order.index') }}" class="book-a-table-btn scrollto d-block d-lg-flex">Back To Order</a>

      </div>
    </div>
  </header>

  
        @if(Session::has('success'))
            <div class="alert alert-success" id="success-message">
                {{ session('success') }}
            </div>
        @endif

  <div class="receipt-container">
    <div class="receipt">
      <h3 class="text-center">Receipt</h3>
      <div class="table-responsive">
        <table class="receipt-table">
          <thead>
            <tr>
              <th>Image</th>
              <th>Item</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Void</th>
            </tr>
          </thead>
          <tbody id="cart-items"></tbody>
          <tfoot>
            <tr>
              <td colspan="2"></td>
              <td><strong>Subtotal</strong></td>
              <td><span id="subtotal">£0.00</span></td>
            </tr>
          </tfoot>
        </table>
      </div>

      <form action="{{ route('order.pay') }}" method="GET">
        <button type="submit" class="subtotal-btn">Checkout</button>
      </form>

      <button class="clear-btn">Clear</button>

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
              <td>
                <div class="quantity-controls">
                  <button onclick="changeQuantity(${index}, -1)">-</button>
                  <span>${item.quantity}</span>
                  <button onclick="changeQuantity(${index}, 1)">+</button>
                </div>
              </td>
              <td>£${itemTotal.toFixed(2)}</td>
              <td><button class="remove-btn" onclick="removeItem(${index})">❌</button></td>
            </tr>`;
        });

        subtotalElement.textContent = `£${subtotal.toFixed(2)}`;
        localStorage.setItem("cart", JSON.stringify(cart));
      }

      window.changeQuantity = function(index, change) {
        if (cart[index].quantity + change > 0) {
          cart[index].quantity += change;
        } else {
          cart.splice(index, 1);
        }
        updateCart();
      };

      window.removeItem = function(index) {
        cart.splice(index, 1);
        updateCart();
      };

      window.clearCart = function() {
        cart = [];
        localStorage.removeItem("cart");
        updateCart();
      };

      document.querySelector(".clear-btn").addEventListener("click", clearCart);
      updateCart();
    });
  </script>

  

<script>
    setTimeout(function() {
        let successMessage = document.getElementById('success-message');
        if (successMessage) {
            successMessage.style.transition = 'opacity 0.5s ease';
            successMessage.style.opacity = '0';
            setTimeout(() => successMessage.style.display = 'none', 500);
        }
    }, 1000);
</script>

</body>
</html>
