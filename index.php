<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Website</title>

    <!-- styles.css -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Bootstrap .css -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- fontawesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">

</head>

<body id="top">

<!-- ================= HEADER MENU SECTION STARTS HERE ================= -->
<!-- ================= HEADER STARTS HERE ================= -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <a class="navbar-brand" href="index.php">
    <img src="assets/images/logo.jpg" width="120" alt="logo">
  </a>

  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mx-auto">
      <li class="nav-item active"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="product.html">Products</a></li>
      <li class="nav-item"><a class="nav-link" href="category.html">Category</a></li>
      <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
    </ul>

    <div class="d-flex align-items-center">

<?php if(isset($_SESSION['user_id'])) { ?>

    <span class="mr-3 font-weight-bold">
        Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
    </span>

    <a href="logout.php" class="btn btn-danger mr-2">
        Logout
    </a>

<?php } else { ?>

    <a href="signup.php" class="btn btn-success mr-2">
        Sign Up
    </a>

    <a href="login.php" class="btn btn-primary mr-2">
        Login
    </a>

<?php } ?>

    <a href="cart.php" class="btn btn-outline-primary">
        <i class="fas fa-shopping-cart"></i>
    </a>

</div>
</nav>
<!-- ================= HEADER ENDS HERE ================= -->

<!-- ================= HEADER MENU SECTION ENDS HERE ================= -->

<!-- ================= HEADER CAROUSEL SECTION STARTS HERE ================= -->
<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="assets/images/istudio.jpg" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="assets/images/11.jpg" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="assets/images/13.jpg" class="d-block w-100" alt="...">
        </div>
    </div>

    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="sr-only">Previous</span>
    </a>

    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="sr-only">Next</span>
    </a>
</div>
<!-- ================= HEADER CAROUSEL SECTION ENDS HERE ================= -->

<!-- ================= SHOP BY CATEGORY ================= -->
<section class="shop_by_category py-5 my-5" id="shop_by_category">
  <div class="container-fluid">

    <div class="section_title text-center mb-5">
      <h1 class="text-capitalize">Shop By Category</h1>
    </div>

    <div class="row">

      <!-- Category 1 -->
      <div class="col-md-4 col-sm-6 mb-4">
        <a href="category.html" class="category-card">
          <img src="assets/images/s2.jpg" class="img-fluid" alt="Category">
          <div class="category-overlay">
            <h4>Jackets</h4>
          </div>
        </a>
      </div>

      <!-- Category 2 -->
      <div class="col-md-4 col-sm-6 mb-4">
        <a href="category.html" class="category-card">
          <img src="assets/images/s1.jpg" class="img-fluid" alt="Category">
          <div class="category-overlay">
            <h4>TShirts</h4>
          </div>
        </a>
      </div>

      <!-- Category 3 -->
      <div class="col-md-4 col-sm-6 mb-4">
        <a href="category.html" class="category-card">
          <img src="assets/images/sh3.jpeg" class="img-fluid" alt="Category">
          <div class="category-overlay">
            <h4>Shoes</h4>
          </div>
        </a>
      </div>

    </div>
  </div>
</section>
<!-- ================= SHOP BY CATEGORY END ================= -->


<!-- ================= PRODUCTS STARTS HERE ================= -->
<section class="products py-5 my-5 bg-light" id="products">
<div class="container">
<div class="section_title text-center mb-5">
<h1 class="text-capitalize">Latest Products</h1>
</div>

<div class="row">

<!-- PRODUCT 1 -->
<div class="col-md-4 col-12 mb-4">
<div class="single_product shadow text-center p-3">
<a href="product_detail.html">
<img src="assets/images/istudio.jpg" class="img-fluid">
</a>
<h4 class="mt-3">White Dress</h4>
<p>₹400</p>
</div>
</div>



<!-- PRODUCT 2 -->
<div class="col-md-4 col-12 mb-4">
<div class="single_product shadow text-center p-3">
<a href="product_detail.html">
<img src="assets/images/red.jpeg" class="img-fluid">
<h4>Red Dress</h4>
<p>₹400</p>
</a>
</div>
</div>



<!-- PRODUCT 3 -->
<div class="col-md-4 col-12 mb-4">
<div class="single_product shadow text-center p-3">
<a href="product_detail.html">
<img src="assets/images/block1.jpeg" class="img-fluid">
<h4>Black Dress</h4>
<p>₹400</p>
</a>
</div>
</div>



<!-- PRODUCT 4 -->
<div class="col-md-4 col-12 mb-4">
<div class="single_product shadow text-center p-3">
<a href="product_detail.html"> 
<img src="assets/images/re2.jpg" class="img-fluid">
<h4>Blue Dress</h4>
<p>₹400</p>
</a>
</div>
</div>



<!-- PRODUCT 5 -->
<div class="col-md-4 col-12 mb-4">
<div class="single_product shadow text-center p-3">
<a href="product_detail.html">  
<img src="assets/images/jacket.jpeg" class="img-fluid">
<h4>Black Dress</h4>
<p>₹400</p>
</a>
</div>
</div>




<!-- PRODUCT 6 -->
<div class="col-md-4 col-12 mb-4">
<div class="single_product shadow text-center p-3">
<a href="product_detail.html">  
<img src="assets/images/re3.jpg" class="img-fluid">
<h4>Black Dress</h4>
<p>₹400</p>
</a>
</div>
</div>

</div>
</div>
</section>

<!-- ================= PRODUCTS ENDS HERE ================= -->

<!-- ================= FEATURES STARTS HERE ================= -->
<section class="feature py-5 mt-5 bg-dark text-white" id="feature">
    <div class="container">
        <div class="section_title text-center mb-5">
            <h1 class="text-capitalize">Our Features</h1>
        </div>

        <div class="row">
            <div class="col-md-4 col-12 text-center">
                <i class="fas fa-shipping-fast fa-3x mb-3"></i>
                <h3>Free Shipping</h3>
                <p>We provide free shipping on all eligible orders to make online shopping simple and affordable for everyone. Every product is carefully packed to prevent damage during transit and shipped through reliable delivery partners. Our fast dispatch process ensures minimal waiting time, while real-time tracking updates keep you informed at every stage of delivery, giving you a smooth, convenient, and worry-free shopping experience.
        </p>
                </p>
            </div>

            <div class="col-md-4 col-12 text-center">
                <i class="fas fa-lock fa-3x mb-3"></i>
                <h3>Secure Payment</h3>
                <p>Your trust matters to us, which is why we use highly secure payment systems to protect your transactions. All payments are processed using advanced encryption and verified gateways to ensure complete safety of your personal and financial information. We support multiple payment options, allowing you to shop confidently knowing your data remains private and protected at all times.
                </p>
            </div>

            <div class="col-md-4 col-12 text-center">
                <i class="fas fa-sync-alt fa-3x mb-3"></i>
                <h3>Easy Returns</h3>
                <p>Customer satisfaction is our priority, and our easy return policy is designed to give you peace of mind. If a product does not meet your expectations, you can request a return or exchange without hassle. Our clear guidelines and responsive support team ensure the process is quick, transparent, and stress-free, helping you shop with confidence every time.
        </p>
        </div>
    </div>
</section>
<!-- ================= FEATURES ENDS HERE ================= -->

<!-- ================= FOOTER STARTS HERE ================= -->
<footer class="pt-5" style="background:#f8f9fa;">
  <div class="container">
    <div class="row">

      <div class="col-md-3 col-12">
        <img src="assets/images/logo.jpg" width="140" class="mb-3">
        <p>Quality products. Secure payments. Fast delivery.</p>
      </div>

      <div class="col-md-3 col-6">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li>About</li>
          <li>Offers & Discounts</li>
          <li>Get Coupon</li>
          <li>Contact Us</li>
        </ul>
      </div>

      <div class="col-md-3 col-6">
        <h5>New Products</h5>
        <ul class="list-unstyled">
          <li>Woman Cloth</li>
          <li>Fashion Accessories</li>
          <li>Man Accessories</li>
          <li>Rubber made Toys</li>
        </ul>
      </div>

      <div class="col-md-3 col-12">
        <h5>Support</h5>
        <ul class="list-unstyled">
          <li>Frequently Asked Questions</li>
          <li>Terms & Conditions</li>
          <li>Privacy Policy</li>
          <li>Report a Payment Issue</li>
        </ul>
      </div>

    </div>

    <hr>
    <p class="text-center mb-0">Copyright ©2020 All rights reserved.</p>
  </div>
</footer>

<!-- SCROLL TO TOP -->
<a href="#top" class="btn btn-light border position-fixed" style="bottom:20px; right:20px;">
  <i class="fas fa-chevron-up"></i>
</a>
<!-- ================= FOOTER ENDS HERE ================= -->


<!-- BOOTSTRAP JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
