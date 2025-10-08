<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Uk Restro New</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/animate.css/animate.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  
  <style>

    /* General Styling */
    body {
        background: url("../img/dark.jpg") top center;
    }
    
    .header-buttons {
        display: flex;
        gap: 10px;
    }

    /* Responsive Header */
    @media (max-width: 768px) {
        .header-buttons {
            flex-direction: column;
            width: 100%;
            align-items: center;
        }
        .header-buttons a {
            width: 100%;
            text-align: center;
        }
    }

    
    .product-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }

    .table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .table th {
        background-color: #cda45e;
        color: white;
        text-align: center;
    }

    .table tbody tr:hover {
        background: rgba(221, 171, 19, 0.2);
    }

    .table th, .table td {
        padding: 12px;
        text-align: center;
        border: 1px solid #cda45e;
    }

 
    @media (max-width: 768px) {
        .table-responsive {
            overflow-x: auto;
            display: block;
        }

        .table th, .table td {
            font-size: 12px;
            padding: 8px;
        }

        .product-image {
            width: 50px;
            height: 50px;
        }
    }

    @media (max-width: 768px) {
        .contact-info i {
            margin-top: 0;
            font-size: 14px;
            display: flex;
            align-items: center;
        }
    }

  </style>
</head>

<body>

  <!-- ======= Top Bar ======= -->
  <div id="topbar" class="d-flex align-items-center ">
    <div class="container d-flex justify-content-between">
      <div class="contact-info d-flex align-items-center w-100">
        <i class="bi bi-phone d-flex align-items-center"><span>+4489 55488 55</span></i>
        <i class="bi bi-clock d-flex align-items-center ms-4"><span> Mon-Sat: 11AM - 23PM</span></i>
      </div>
    </div>
  </div>

  <!-- ======= Header ======= -->
  <header id="header" class="d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">  
      <div class="d-flex justify-content-center mt-3">
        <a href="{{ route('viewOrderData') }}" class="book-a-table-btn scrollto">ORDER</a>
        <a href="" class="book-a-table-btn scrollto">PAYMENT</a>
      </div>

      <div class="header-buttons">
        <a href="{{ route('AddItem') }}" class="book-a-table-btn scrollto">Add Item</a>
        <a href="{{ route('index') }}" class="book-a-table-btn scrollto">LogOut</a>
      </div>
    </div>
  </header>

  <div class="container">

    @if(Session::has('success'))
      <div class="alert alert-success" id="success-message">
        {{ session('success') }}
      </div>
    @endif

    @if(isset($products) && $products->isNotEmpty())
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead class="thead-light">
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Price</th>
              <th>Category</th>
              <th>Image</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $product)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->name }}</td>
                <td>£{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->mainId == 1 ? 'Food' : 'Drinks' }} </td>
                <td>
                  @if($product->image)
                    <img src="/storage/{{ $product->image }}" class="product-image img-fluid">
                  @else
                    No Image
                  @endif
                </td>
                <td>
                  <a href="{{ route('items.edit', $product->id) }}" class="btn btn-success btn-sm">Edit</a>
                  <form action="{{ route('items.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <p class="text-center">No products available.</p>
    @endif
  </div>

  <!-- Success Message Auto Hide -->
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
