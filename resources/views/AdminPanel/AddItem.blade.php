<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>UK Restro - Add Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
  <!-- Favicons -->
<link href="{{ asset('img/favicon.png') }}" rel="icon">
<link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">


  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/animate.css/animate.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        body {
             background: url("{{ asset('img/dark.jpg') }}") top center no-repeat;
            color: white;
        }

        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: #1c1c1c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(255, 255, 255, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: white;
        }

        .form-control {
            border-radius: 8px;
            background-color: #2a2a2a;
            color: white;
            border: 1px solid#cda45e;
        }

        

        .form-control:focus {
            background-color: #333;
            border-color: #cda45e;
            box-shadow: none;
        }

        .btn-custom {
            background-color:#cda45e;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            padding: 10px;
            width: 100%;
            transition: all 0.3s ease-in-out;
        }

        .btn-custom:hover {
            background-color: #cda45e;
            transform: scale(1.05);
        }

        .btn-cancel {
            background-color: #555;
        }

        .btn-cancel:hover {
            background-color: #777;
        }

   
        input.form-control, 
       textarea.form-control, 
       select.form-control {
       color: white !important; 
       background-color: #2a2a2a !important; 
       border: 1px solid #cda45e;
       }

    input.form-control::placeholder {
    color: rgba(255, 255, 255, 0.6); 
   }

       input.form-control:focus {
       background-color: #333 !important;
      color: white !important;
       border-color: #cda45e;
    }


      

        
    </style>
</head>

<body>
   <!-- ======= Top Bar ======= -->
  <div id="topbar" class="d-flex align-items-center fixed-top">
    <div class="container d-flex justify-content-center justify-content-md-between">

      <div class="contact-info d-flex align-items-center">
        <i class="bi bi-phone d-flex align-items-center"><span>+4489 55488 55</span></i>
        
        
      </div>

      <div class="languages contact-info d-none d-md-flex align-items-center">
        <ul>
          <li><i class="bi bi-clock d-flex align-items-center ms-4"><span> Mon-Sat: 11AM - 23PM</span></i></li>
          <!-- <li><a href="#"></a></li> -->
        </ul>
      </div>
    </div>
  </div>


    <div class="container">
        <div class="form-container">
            <h2 class="text-center mb-4">Add New Item</h2>

            <form action="{{ route('AddItems') }}" method="POST" enctype="multipart/form-data">
            @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Item Name:</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                <label for="type" class="form-label">Type:</label>
                <select name="mainId" id="type" class="form-control" required>
                <option value="">Select Type</option>
                <option value="1">Food</option>
                <option value="2">Drinks</option>
               </select>
</div>


                

                <div class="mb-3">
                    <label for="price" class="form-label">Price (£):</label>
                    <input type="number" name="price" id="price" class="form-control" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Upload Image:</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-custom">Add Item</button>
                    <a href="{{ route('items.view') }}" class="btn btn-custom btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   
</body>

</html>
