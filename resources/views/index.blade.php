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

  <!-- Template Main CSS File -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">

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

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-cente">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-lg-between">

      <h1 class="logo me-auto me-lg-0"><a href="index.html">UkRestro</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo me-auto me-lg-0"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">About</a></li>
          <li><a class="nav-link scrollto" href="#menu">Menu</a></li>
          <li><a class="nav-link scrollto" href="#specials">Specials</a></li>
          <li><a class="nav-link scrollto" href="#gallery">Gallery</a></li>
          <li><a class="nav-link scrollto" href="#contact">Contact</a></li>
          <li><a class="nav-link scrollto" href="{{ route('AdminLogin') }}">Login</a></li>

          <!-- <li class="dropdown"><a href="#"><span>Drop Down</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#">Drop Down 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Drop Down</span> <i class="bi bi-chevron-right"></i></a>
                <ul>
                  <li><a href="#">Deep Drop Down 1</a></li>
                  <li><a href="#">Deep Drop Down 2</a></li>
                  <li><a href="#">Deep Drop Down 3</a></li>
                  <li><a href="#">Deep Drop Down 4</a></li>
                  <li><a href="#">Deep Drop Down 5</a></li>
                </ul>
              </li>
              <li><a href="#">Drop Down 2</a></li>
              <li><a href="#">Drop Down 3</a></li>
              <li><a href="#">Drop Down 4</a></li>
            </ul>
          </li> -->
        
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
      <a href="{{ route('order.index') }}" class="book-a-table-btn scrollto d-none d-lg-flex">Order Here</a>

    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
    <div class="container position-relative text-center text-lg-start" data-aos="zoom-in" data-aos-delay="100">
      <div class="row">
        <div class="col-lg-8">
          <h1>Experience the Best at <span>UkRestro</span></h1>
          <h2>Serving delicious meals with love for over 20 years!!</h2>

          <div class="btns">
            <a href="#menu" class="btn-menu animated fadeInUp scrollto">Our Menu</a>
            <a href="{{ route('order.index') }}" class="btn-book animated fadeInUp scrollto">Order Here</a>
          </div>
        </div>
        <div class="col-lg-4 d-flex align-items-center justify-content-center position-relative" data-aos="zoom-in" data-aos-delay="200">
          <a href="https://www.youtube.com/watch?v=GlrxcuEDyF8" class="glightbox play-btn"></a>
        </div>

      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container" data-aos="fade-up">

        <div class="row">
          <div class="col-lg-6 order-1 order-lg-2" data-aos="zoom-in" data-aos-delay="100">
            <div class="about-img">
            <img src="{{ asset('img/about2.jpg') }}" alt="">
            </div>
          </div>
          <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1 content">
            <h3>we are committed to providing an unforgettable dining experience</h3>
            <p class="fst-italic">
            with high-quality ingredients, expertly crafted dishes, and warm hospitality.
            </p>
            <ul>
              <li><i class="bi bi-check-circle"></i> We use only the freshest ingredients to create flavorful.</li>
              <li><i class="bi bi-check-circle"></i> Our chefs bring passion and expertise to every dish.</li>
              <li><i class="bi bi-check-circle"></i>We prioritize customer satisfaction you can enjoy your meal.</li>
            </ul>
            <p>
            Whether you're joining us for a casual meal or a special occasion, we strive to make every visit a delightful experience.
             Come and enjoy the flavors of excellence with us!
            </p>
          </div>
        </div>

      </div>
    </section><!-- End About Section -->

    <!-- ======= Why Us Section ======= -->
    <section id="why-us" class="why-us">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Why Us</h2>
          <p>Why Choose Our Restaurant</p>
        </div>

        <div class="row">

          <div class="col-lg-4">
            <div class="box" data-aos="zoom-in" data-aos-delay="100">
              <span>01</span>
              <h4>Innovative & Diverse Menu</h4>
              <p>From classic favorites to unique chef’s specials, we offer a diverse menu that caters to all tastes and preferences.</p>
            </div>
          </div>

          <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="box" data-aos="zoom-in" data-aos-delay="200">
              <span>02</span>
              <h4>Fresh & High-Quality Ingredients</h4>
              <p>We source only the finest and freshest ingredients to craft delicious, flavorful dishes that satisfy your cravings.</p>
            </div>
          </div>

          <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="box" data-aos="zoom-in" data-aos-delay="300">
              <span>03</span>
              <h4> Exceptional Service & Ambiance</h4>
              <p>Our friendly staff and cozy atmosphere create the perfect setting for a memorable dining experience, whether casual or special.</p>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Why Us Section -->

    <!-- ======= Menu Section ======= -->
    <section id="menu" class="menu section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Menu</h2>
          <p>Check Our Tasty Menu</p>
        </div>

        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-12 d-flex justify-content-center">
            <ul id="menu-flters">
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-starters">Starters</li>
              <li data-filter=".filter-salads">Salads</li>
              <li data-filter=".filter-specialty">Specialty</li>
            </ul>
          </div>
        </div>

        <div class="row menu-container" data-aos="fade-up" data-aos-delay="200">

          <div class="col-lg-6 menu-item filter-starters">
          <img src="{{ asset('img/menu/lobster-bisque.jpg') }}"  class="menu-img" alt="">
           
            <div class="menu-content">
              <a href="#">Lobster Bisque</a><span>$5.95</span>
            </div>
            <div class="menu-ingredients">
              Lorem, deren, trataro, filede, nerada
            </div>
          </div>

          <div class="col-lg-6 menu-item filter-specialty">
          <img src="{{ asset('img/menu/bread-barrel.jpg') }}" class="menu-img" alt="">
          
            <div class="menu-content">
              <a href="#">Bread Barrel</a><span>$6.95</span>
            </div>
            <div class="menu-ingredients">
              Lorem, deren, trataro, filede, nerada
            </div>
          </div>

          <div class="col-lg-6 menu-item filter-starters">
          <img src="{{ asset('img/menu/cake.jpg') }}" class="menu-img" alt="">         
            <div class="menu-content">
              <a href="#">Crab Cake</a><span>$7.95</span>
            </div>
            <div class="menu-ingredients">
              A delicate crab cake served on a toasted roll with lettuce and tartar sauce
            </div>
          </div>

          <div class="col-lg-6 menu-item filter-salads">
          <img src="{{ asset('img/menu/caesar.jpg') }}" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Caesar Selections</a><span>$8.95</span>
            </div>
            <div class="menu-ingredients">
              Lorem, deren, trataro, filede, nerada
            </div>
          </div>

          <div class="col-lg-6 menu-item filter-specialty">
          <img src="{{ asset('img/menu/tuscan-grilled.jpg') }}"  class="menu-img" alt="">
            
            <div class="menu-content">
              <a href="#">Tuscan Grilled</a><span>$8.95</span>
            </div>
            <div class="menu-ingredients">
              Grilled chicken with provolone, artichoke hearts, and roasted red pesto
            </div>
          </div>

          <div class="col-lg-6 menu-item filter-starters">
          <img src="{{ asset('img/menu/mozzarella.jpg') }}" class="menu-img" alt="">
           
            <div class="menu-content">
              <a href="#">Mozzarella Stick</a><span>$4.95</span>
            </div>
            <div class="menu-ingredients">
              Lorem, deren, trataro, filede, nerada
            </div>
          </div>

          <div class="col-lg-6 menu-item filter-salads">
          <img src="{{ asset('img/menu/greek-salad.jpg') }}" class="menu-img" alt="">          
            <div class="menu-content">
              <a href="#">Greek Salad</a><span>$9.95</span>
            </div>
            <div class="menu-ingredients">
              Fresh spinach, crisp romaine, tomatoes, and Greek olives
            </div>
          </div>

          <div class="col-lg-6 menu-item filter-salads">
          <img src="{{ asset('img/menu/spinach-salad.jpg') }}"  class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Spinach Salad</a><span>$10.95</span>
            </div>
            <div class="menu-ingredients">
              Fresh spinach with mushrooms, hard boiled egg, and warm bacon vinaigrette
            </div>
          </div>

          <div class="col-lg-6 menu-item filter-specialty">
          <img src="{{ asset('img/menu/lobster-roll.jpg') }}" alt="" class="menu-img">
           
            <div class="menu-content">
              <a href="#">Lobster Roll</a><span>$10.95</span>
            </div>
            <div class="menu-ingredients">
              Plump lobster meat, mayo and crisp lettuce on a toasted bulky roll
            </div>
          </div>


          <div class="col-lg-6 menu-item filter-specialty">
          <img src="{{ asset('img/menu/menu8.jpg') }}" alt="" class="menu-img">
           
            <div class="menu-content">
              <a href="#">Lobster Roll</a><span>$10.95</span>
            </div>
            <div class="menu-ingredients">
              Plump lobster meat, mayo and crisp lettuce on a toasted bulky roll
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Menu Section -->

    <!-- ======= Specials Section ======= -->
    <section id="specials" class="specials">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Specials</h2>
          <p>Check Our Specials</p>
        </div>

        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-3">
            <ul class="nav nav-tabs flex-column">
              <li class="nav-item">
                <a class="nav-link active show" data-bs-toggle="tab" href="#tab-1">Mushroom Risotto</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-2">Herb-crusted Lamb</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-3"> Spicy Prawn Yum Soup</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-4">Slow-cooked Beef</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-5"> Dark Chocolate Lava</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-9 mt-4 mt-lg-0">
            <div class="tab-content">
              <div class="tab-pane active show" id="tab-1">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Italian dish made with Arborio rice</h3>
                    <p class="fst-italic">A rich and creamy Italian dish made with Arborio rice, slowly cooked in a savory broth with wild mushrooms,</p>
                    <p> finished with a drizzle of luxurious truffle oil and freshly grated Parmesan cheese.
                        The perfect balance of earthy flavors and indulgent texture makes this a must-try delicacy.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('img/sp7.jpg') }}" alt="" class="img-fluid">
                  
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-2">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>juicy lamb chops coated with a fragrant</h3>
                    <p class="fst-italic">Tender, juicy lamb chops coated with a fragrant blend of herbs and spices, seared to perfection, and served with a refreshing mint sauce.</p>
                    <p>This dish offers a perfect harmony of bold flavors and delicate tenderness that will leave you craving more.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('img/sp2.jpg') }}" alt="" class="img-fluid">
                  
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-3">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Spicy Prawn Tom Yum Soupt</h3>
                    <p class="fst-italic">A Thai classic, this hot and sour soup is packed with fresh prawns, lemongrass, kaffir lime leaves, and chili, creating an explosion of flavors in every spoonful.</p>
                    <p>Its aromatic broth is both comforting and refreshing, making it an irresistible treat.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('img/sp7.jpg') }}" alt="" class="img-fluid">
                  
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-4">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Slow-cooked Beef Ribs in Red Wine Sauce</h3>
                    <p class="fst-italic">Succulent beef ribs braised for hours in a rich red wine reduction, infused with aromatic herbs and spices. </p>
                    <p>The meat falls off the bone effortlessly, offering a melt-in-your-mouth experience paired with buttery mashed potatoes.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('img/sp5.jpg') }}" alt="" class="img-fluid">
                   
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-5">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Dark Chocolate Lava Cake with Vanilla</h3>
                    <p class="fst-italic">A decadent dessert featuring a warm, gooey chocolate center that oozes with every bite.</p>
                    <p>Paired with creamy vanilla bean ice cream, this indulgent treat is a perfect balance of rich chocolate and refreshing sweetness.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('img/sp4.jpeg') }}" alt="" class="img-fluid">
                
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section><!-- End Specials Section -->

    <!-- ======= Events Section ======= -->


    <!-- End Events Section -->

    <!-- ======= Book A Table Section ======= -->
   
    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Testimonials</h2>
          <p>What they're saying about us</p>
        </div>

        <div class="testimonials-slider swiper-container" data-aos="fade-up" data-aos-delay="100">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  "The dining experience here was exceptional! The flavors were rich, the presentation was beautiful, and the service was top-notch. Every dish was crafted with perfection, making it a truly memorable experience."
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('img/testimonials/testimonials-1.jpg') }}" alt="" class="testimonial-img">
               
                <h3>John Goodman</h3>
                <h4>Ceo &amp; Founder</h4>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
               "An absolutely delightful experience! The food was exquisite, the ambiance was warm and inviting, and the service was outstanding. I highly recommend this place to anyone looking for a perfect dining experience."
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('img/testimonials/testimonials-2.jpg') }}" alt="" class="testimonial-img">
              
                <h3>Sara Kithu</h3>
                <h4>Designer</h4>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  "A truly remarkable experience! The food was delicious, the atmosphere was cozy, and the staff was incredibly attentive. Every visit feels special, and I will definitely be coming back!"
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('img/testimonials/testimonials-3.jpg') }}" alt="" class="testimonial-img">
               
                <h3>Jena Karlis</h3>
                <h4>Store Owner</h4>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  "An absolutely wonderful dining experience! The flavors were exquisite, the service was top-notch, and the ambiance was perfect. I highly recommend it to anyone looking for a great meal."
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('img/testimonials/testimonials-4.jpg') }}" alt="" class="testimonial-img">
               
                <h3>Pandu Brandon</h3>
                <h4>Freelancer</h4>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  "Exceptional service and mouthwatering dishes! Every bite was a delight, and the attention to detail in both presentation and taste was remarkable. I will definitely be coming back!"
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('img/testimonials/testimonials-5.jpg') }}" alt="" class="testimonial-img">
               
                <h3>Tharsh Kailash</h3>
                <h4>Entrepreneur</h4>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>
    </section><!-- End Testimonials Section -->

    <!-- ======= Gallery Section ======= -->
    <section id="gallery" class="gallery">

      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>Gallery</h2>
          <p>Some photos from Our Restaurant</p>
        </div>
      </div>

      <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-0">

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
            <a href="{{ asset('img/gallery/gallery-20.jpg') }}" class="gallery-lightbox" data-gall="gallery-item">
    <img src="{{ asset('img/gallery/gallery-20.jpg') }}" alt="" class="img-fluid">
</a>

            </div>
          </div>

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
            <a href="{{ asset('img/gallery/gallery-1.jpg') }}" class="gallery-lightbox" data-gall="gallery-item">
    <img src="{{ asset('img/gallery/gallery-1.jpg') }}" alt="" class="img-fluid">
</a>

            </div>
          </div>

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
            <a href="{{ asset('img/gallery/gallery-17.jpg') }}" class="gallery-lightbox" data-gall="gallery-item">
    <img src="{{ asset('img/gallery/gallery-17.jpg') }}" alt="" class="img-fluid">
</a>
             
            </div>
          </div>

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
            <a href="{{ asset('img/gallery/gallery-18.jpg') }}" class="gallery-lightbox" data-gall="gallery-item">
    <img src="{{ asset('img/gallery/gallery-18.jpg') }}" alt="" class="img-fluid">
</a>
            
            </div>
          </div>

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
            <a href="{{ asset('img/gallery/gallery-5.jpg') }}" class="gallery-lightbox" data-gall="gallery-item">
    <img src="{{ asset('img/gallery/gallery-5.jpg') }}" alt="" class="img-fluid">
</a>
              
            </div>
          </div>

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
            <a href="{{ asset('img/gallery/gallery-6.jpg') }}" class="gallery-lightbox" data-gall="gallery-item">
    <img src="{{ asset('img/gallery/gallery-6.jpg') }}" alt="" class="img-fluid">
</a>
              
            </div>
          </div>

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
            <a href="{{ asset('img/gallery/gallery-15.jpg') }}" class="gallery-lightbox" data-gall="gallery-item">
    <img src="{{ asset('img/gallery/gallery-15.jpg') }}" alt="" class="img-fluid">
</a>
            
            </div>
          </div>

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
            <a href="{{ asset('img/gallery/gallery-19.jpg') }}" class="gallery-lightbox" data-gall="gallery-item">
    <img src="{{ asset('img/gallery/gallery-19.jpg') }}" alt="" class="img-fluid">
</a>
             
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Gallery Section -->


    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Contact</h2>
          <p>Contact Us</p>
        </div>
      </div>

      <div data-aos="fade-up">
        <iframe style="border:0; width: 100%; height: 350px;" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12097.433213460943!2d-74.0062269!3d40.7101282!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb89d1fe6bc499443!2sDowntown+Conference+Center!5e0!3m2!1smk!2sbg!4v1539943755621" frameborder="0" allowfullscreen></iframe>
      </div>

      <div class="container" data-aos="fade-up">

        <div class="row mt-5">

          <div class="col-lg-4">
            <div class="info">
              <div class="address">
                <i class="bi bi-geo-alt"></i>
                <h4>Location:</h4>
                <p>A108 Adam Street, UK, NY 535022</p>
              </div>

              <div class="open-hours">
                <i class="bi bi-clock"></i>
                <h4>Open Hours:</h4>
                <p>
                  Monday-Saturday:<br>
                  11:00 AM - 24:00 PM
                </p>
              </div>

              <div class="email">
                <i class="bi bi-envelope"></i>
                <h4>Email:</h4>
                <p>uk@restro.com</p>
              </div>

              <div class="phone">
                <i class="bi bi-phone"></i>
                <h4>Call:</h4>
                <p>+4479 55458 552</p>
              </div>

            </div>

          </div>

          <div class="col-lg-8 mt-5 mt-lg-0">  
                
         <form method="POST" action="{{ route('contact.store') }}" role="form" class="php-email-form"  enctype="multipart/form-data">
            @csrf
              <div class="row">
                <div class="col-md-6 form-group">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
                </div>
                <div class="col-md-6 form-group mt-3 mt-md-0">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                </div>
              </div>
              <div class="form-group mt-3">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
              </div>
              <div class="form-group mt-3">
                <textarea class="form-control" name="message" rows="8" placeholder="Message" required></textarea>
              </div>
              <div class="my-3">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
              </div>
              <div class="text-center"><button type="submit">Send Message</button></div>
            </form>

          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-3 col-md-6">
            <div class="footer-info">
              <h3>UkRestro</h3>
              <p>
                A108 Adam Street <br>
                NY 535022, UK<br><br>
                <strong>Phone:</strong> +4459 5548 65<br>
                <strong>Email:</strong> uk@restro.com<br>
              </p>
              <div class="social-links mt-3">
                <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
                <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
                <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
                <a href="#" class="google-plus"><i class="bx bxl-skype"></i></a>
                <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
              </div>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <h4>Navigation</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Home</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">About us</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Services</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Terms of service</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Privacy policy</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>Opening Times</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Monday 11:00-18:00</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Tuesday 11:00-18:00</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Wenesday 11:00-18:00</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Thursday 11:00-18:00</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Friday 11:00-18:00</a></li>
              
              
            </ul>
          </div>

          <div class="col-lg-4 col-md-6 footer-newsletter">
            <h4>Our Newsletter</h4>
            <p>Get exclusive offers, updates, and special promotions directly to your inbox!</p>
            
        <form action="{{ route('subscribe') }}" method="POST" enctype="multipart/form-data">
            @csrf
              <input type="email" name="email"><input type="submit" value="Subscribe">
            </form>

          </div>

        </div>
      </div>
    </div>

    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong><span>UkRestro</span></strong>. All Rights Reserved
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/restaurantly-restaurant-template/ -->
        Designed by <a href="https://bootstrapmade.com/">Oyslans</a>
      </div>
    </div>
  </footer><!-- End Footer -->

  <div id="preloader"></div>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

   <!-- Vendor JS Files -->
   <script src="{{ asset('vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('js/main.js') }}"></script>


  <script>
    document.querySelector('.php-email-form').addEventListener('submit', function(event) {
        setTimeout(() => {
            window.location.reload();
        }, 2000);
    });
</script>


</body>

</html>