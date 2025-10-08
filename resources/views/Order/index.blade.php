<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Menu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: black;
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        /* Shopping Basket Icon */
        .basket {
            position: fixed;
            top: 20px;
            right: 30px;
            font-size: 24px;
            color: #cda45e;
            z-index: 1000;
        }

        .basket a {
            text-decoration: none;
            color: #cda45e;
        }

        .basket i {
            font-size: 30px;
            color: #cda45e;
        }

        .cart-count {
            background: red;
            color: white;
            font-size: 14px;
            padding: 2px 8px;
            border-radius: 50%;
            position: absolute;
            top: -5px;
            right: -10px;
        }
        .btn-custom{
            background: #cda45e;
        }
        

        /* Food Cards */
        .food-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: 0.3s;
            background: #fff;
            width: 100%;
        }

        .food-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 2px solid #cda45e;
        }

        .card-body {
            padding: 5px;
            text-align: center;
        }

        .card-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .price {
            font-size: 16px;
            color: #cda45e;
            font-weight: bold;
        }

        /* Custom Grid: 5 Items Per Row */
        .custom-col {
            flex: 0 0 20%;
            max-width: 20%;
            padding: 10px;
        }

        @media (max-width: 992px) {
            .custom-col {
                flex: 0 0 33.33%;
                max-width: 33.33%;
            }
        }

        @media (max-width: 768px) {
            .custom-col {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        @media (max-width: 576px) {
            .custom-col {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

          .highlight {
           border: 8px solid #cda45e; !important; 
           box-shadow: 0px 0px 10px rgba(40, 167, 69, 0.7); 
         }

    </style>
</head>
<body>
<div class="container">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <!-- Back Button -->
         
        <a href="{{ route('index') }}" class="btn btn-outline-light"> 
            <i class="fas fa-arrow-left"></i>
        </a>


        <!-- Search Bar -->
        <div class="input-group" style="width: 300px;">
         <input type="text" class="form-control" id="searchBar" placeholder="Search items..." onkeyup="searchItems()">
        </div>


        <!-- Shopping Basket Icon -->
        <div class="basket">
            <a href="{{ route('AddToCart')}}">
                <i class="fas fa-shopping-cart"></i> 
                <span class="cart-count">0</span>
            </a>
        </div>
    </div>

    <!-- Food Listing -->
    <div class="row d-flex justify-content-center mt-5">
        @foreach($products as $product)
            <div class="custom-col">
                <div class="card food-card add-to-cart" 
                     data-id="{{ $product->id }}"
                     data-name="{{ $product->name }}"
                     data-price="{{ $product->price }}"
                     data-image="{{ asset('storage/' . $product->image) }}">
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         class="card-img-top" 
                         alt="{{ $product->name }}">          
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="price">£{{ number_format($product->price, 2) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>


<!-- JavaScript Search -->
<script>
    function searchItems() {
        let query = document.getElementById("searchBar").value.toLowerCase();
        let items = document.querySelectorAll(".food-card");

        items.forEach(item => {
            let itemName = item.getAttribute("data-name") ? item.getAttribute("data-name").toLowerCase() : "";

            if (query === "" || itemName.includes(query)) {
                item.style.display = "block"; 
            } else {
                item.style.display = "none"; 
            }
        });
    }
</script>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
   
document.addEventListener("DOMContentLoaded", function() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    updateCartCount();

    // Add event listener to food cards
    document.querySelectorAll(".food-card").forEach(card => {
        card.addEventListener("click", function() {
            let product = {
                id: this.getAttribute("data-id"),
                name: this.getAttribute("data-name"),
                price: this.getAttribute("data-price"),
                image: this.getAttribute("data-image"),
                quantity: 1
            };

            // Check if the item is already in the cart
            let existingItem = cart.find(item => item.id === product.id);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push(product);
            }

            // Save to local storage
            localStorage.setItem("cart", JSON.stringify(cart));
            updateCartCount();

             // Remove highlight from all cards and add it to the clicked one
            document.querySelectorAll(".food-card").forEach(item => item.classList.remove("highlight"));
            this.classList.add("highlight");
        });
    });

    // Update cart count in the basket
    function updateCartCount() {
        let cartCount = cart.reduce((total, item) => total + item.quantity, 0);
        document.querySelector(".cart-count").innerText = cartCount;
    }

    // Redirect to AddToCart view when basket is clicked
    document.querySelector(".basket a").addEventListener("click", function(event) {
        event.preventDefault();
        window.location.href = "{{ route('AddToCart') }}";
    });
});
</script>



</body>
</html>
